<?php
/**
 * Photo Sharing Email Notification System
 * Works with existing user_master table
 */

// Database Configuration
class Database {
    private $host = 'localhost';
    private $dbname = 'your_database_name'; // UPDATE THIS
    private $username = 'root';
    private $password = '';
    private $conn;
    
    public function connect() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            return $this->conn;
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}

// ============================================
// DATABASE SETUP - Additional Tables Only
// ============================================
class DatabaseSetup {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Create additional tables needed for photo sharing
     * (user_master already exists)
     */
    public function createTables() {
        // Albums table
        $albumsTable = "CREATE TABLE IF NOT EXISTS albums (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            album_name VARCHAR(200) NOT NULL,
            description TEXT,
            photo_count INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES user_master(id) ON DELETE CASCADE,
            INDEX idx_user (user_id)
        )";
        
        // Photos table
        $photosTable = "CREATE TABLE IF NOT EXISTS photos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            album_id INT NOT NULL,
            user_id INT NOT NULL,
            photo_path VARCHAR(255) NOT NULL,
            photo_name VARCHAR(200),
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES user_master(id) ON DELETE CASCADE,
            INDEX idx_album (album_id)
        )";
        
        // Shared albums table
        $sharedAlbumsTable = "CREATE TABLE IF NOT EXISTS shared_albums (
            id INT AUTO_INCREMENT PRIMARY KEY,
            album_id INT NOT NULL,
            sender_id INT NOT NULL,
            receiver_id INT NOT NULL,
            shared_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_viewed BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE CASCADE,
            FOREIGN KEY (sender_id) REFERENCES user_master(id) ON DELETE CASCADE,
            FOREIGN KEY (receiver_id) REFERENCES user_master(id) ON DELETE CASCADE,
            UNIQUE KEY unique_share (album_id, sender_id, receiver_id),
            INDEX idx_receiver (receiver_id)
        )";
        
        // Shared photos table
        $sharedPhotosTable = "CREATE TABLE IF NOT EXISTS shared_photos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            photo_id INT NOT NULL,
            sender_id INT NOT NULL,
            receiver_id INT NOT NULL,
            shared_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_viewed BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE,
            FOREIGN KEY (sender_id) REFERENCES user_master(id) ON DELETE CASCADE,
            FOREIGN KEY (receiver_id) REFERENCES user_master(id) ON DELETE CASCADE,
            UNIQUE KEY unique_photo_share (photo_id, sender_id, receiver_id),
            INDEX idx_receiver (receiver_id)
        )";
        
        try {
            $this->conn->exec($albumsTable);
            $this->conn->exec($photosTable);
            $this->conn->exec($sharedAlbumsTable);
            $this->conn->exec($sharedPhotosTable);
            echo "✓ All photo sharing tables created successfully!\n";
        } catch(PDOException $e) {
            echo "Error creating tables: " . $e->getMessage() . "\n";
        }
    }
}

// ============================================
// USER MANAGER - Works with user_master table
// ============================================
class UserManager {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Get user by ID from user_master
     */
    public function getUserById($userId) {
        $stmt = $this->conn->prepare("
            SELECT id, name, email, contact, gender, address 
            FROM user_master 
            WHERE id = :id AND status = 1
        ");
        $stmt->execute([':id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get user by email
     */
    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare("
            SELECT id, name, email, contact, gender, address 
            FROM user_master 
            WHERE email = :email AND status = 1
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Search users by name or email
     */
    public function searchUsers($searchTerm) {
        $stmt = $this->conn->prepare("
            SELECT id, name, email, contact, gender 
            FROM user_master 
            WHERE (name LIKE :term OR email LIKE :term) AND status = 1
            LIMIT 20
        ");
        $stmt->execute([':term' => "%$searchTerm%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get all active users
     */
    public function getAllUsers() {
        $stmt = $this->conn->query("
            SELECT id, name, email, contact 
            FROM user_master 
            WHERE status = 1 
            ORDER BY name
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// ============================================
// PHOTO SHARING CLASS
// ============================================
class PhotoSharing {
    private $conn;
    private $notifier;
    
    public function __construct($conn, $notifier = null) {
        $this->conn = $conn;
        $this->notifier = $notifier;
    }
    
    /**
     * Share album with users (fetches email from user_master)
     */
    public function shareAlbum($albumId, $senderId, $receiverIds) {
        try {
            $this->conn->beginTransaction();
            
            // Get album info and sender details from user_master
            $stmt = $this->conn->prepare("
                SELECT a.*, u.name as owner_name, u.email as owner_email
                FROM albums a
                JOIN user_master u ON a.user_id = u.id
                WHERE a.id = :album_id AND a.user_id = :sender_id
            ");
            $stmt->execute([':album_id' => $albumId, ':sender_id' => $senderId]);
            $album = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$album) {
                throw new Exception("Album not found or unauthorized");
            }
            
            $results = [];
            
            foreach ($receiverIds as $receiverId) {
                // Insert share record
                $stmt = $this->conn->prepare("
                    INSERT INTO shared_albums (album_id, sender_id, receiver_id)
                    VALUES (:album_id, :sender_id, :receiver_id)
                    ON DUPLICATE KEY UPDATE shared_at = CURRENT_TIMESTAMP
                ");
                $stmt->execute([
                    ':album_id' => $albumId,
                    ':sender_id' => $senderId,
                    ':receiver_id' => $receiverId
                ]);
                
                // Fetch receiver's email from user_master
                $receiver = (new UserManager($this->conn))->getUserById($receiverId);
                
                // Send email notification
                if ($this->notifier && $receiver && !empty($receiver['email'])) {
                    $albumUrl = "https://yourapp.com/album/$albumId";
                    $emailResult = $this->notifier->sendAlbumShareNotification(
                        $receiver['email'],
                        $receiver['name'],
                        $album['owner_name'],
                        $album['album_name'],
                        $albumUrl,
                        $album['photo_count']
                    );
                    
                    $results[] = [
                        'receiver_id' => $receiverId,
                        'receiver_name' => $receiver['name'],
                        'receiver_email' => $receiver['email'],
                        'email_sent' => $emailResult['success'],
                        'message' => $emailResult['success'] ? 'Email sent' : $emailResult['message']
                    ];
                } else {
                    $results[] = [
                        'receiver_id' => $receiverId,
                        'error' => 'No email found for user'
                    ];
                }
            }
            
            $this->conn->commit();
            return ['success' => true, 'results' => $results];
            
        } catch(Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Share photos with users (fetches email from user_master)
     */
    public function sharePhotos($photoIds, $senderId, $receiverIds) {
        try {
            $this->conn->beginTransaction();
            
            // Get sender info from user_master
            $sender = (new UserManager($this->conn))->getUserById($senderId);
            
            if (!$sender) {
                throw new Exception("Sender not found");
            }
            
            $results = [];
            
            foreach ($receiverIds as $receiverId) {
                // Insert share records for each photo
                foreach ($photoIds as $photoId) {
                    $stmt = $this->conn->prepare("
                        INSERT INTO shared_photos (photo_id, sender_id, receiver_id)
                        VALUES (:photo_id, :sender_id, :receiver_id)
                        ON DUPLICATE KEY UPDATE shared_at = CURRENT_TIMESTAMP
                    ");
                    $stmt->execute([
                        ':photo_id' => $photoId,
                        ':sender_id' => $senderId,
                        ':receiver_id' => $receiverId
                    ]);
                }
                
                // Fetch receiver's email from user_master
                $receiver = (new UserManager($this->conn))->getUserById($receiverId);
                
                // Send email notification
                if ($this->notifier && $receiver && !empty($receiver['email'])) {
                    $viewUrl = "https://yourapp.com/shared/photos/" . implode(',', $photoIds);
                    $emailResult = $this->notifier->sendPhotoShareNotification(
                        $receiver['email'],
                        $receiver['name'],
                        $sender['name'],
                        count($photoIds),
                        $viewUrl
                    );
                    
                    $results[] = [
                        'receiver_id' => $receiverId,
                        'receiver_name' => $receiver['name'],
                        'receiver_email' => $receiver['email'],
                        'email_sent' => $emailResult['success'],
                        'message' => $emailResult['success'] ? 'Email sent' : $emailResult['message']
                    ];
                } else {
                    $results[] = [
                        'receiver_id' => $receiverId,
                        'error' => 'No email found for user'
                    ];
                }
            }
            
            $this->conn->commit();
            return ['success' => true, 'results' => $results];
            
        } catch(Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Get albums shared with user
     */
    public function getSharedAlbums($userId) {
        $stmt = $this->conn->prepare("
            SELECT sa.*, a.album_name, a.photo_count, a.description,
                   u.name as sender_name, u.email as sender_email, u.contact as sender_contact
            FROM shared_albums sa
            JOIN albums a ON sa.album_id = a.id
            JOIN user_master u ON sa.sender_id = u.id
            WHERE sa.receiver_id = :user_id
            ORDER BY sa.shared_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get photos shared with user
     */
    public function getSharedPhotos($userId) {
        $stmt = $this->conn->prepare("
            SELECT sp.*, p.photo_name, p.photo_path,
                   u.name as sender_name, u.email as sender_email
            FROM shared_photos sp
            JOIN photos p ON sp.photo_id = p.id
            JOIN user_master u ON sp.sender_id = u.id
            WHERE sp.receiver_id = :user_id
            ORDER BY sp.shared_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// ============================================
// EMAIL NOTIFIER (using PHPMailer)
// ============================================

// Manual PHPMailer include (no Composer needed)
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailNotifier {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->setupSMTP();
    }
    
    private function setupSMTP() {
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.gmail.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'your-email@gmail.com';      // UPDATE THIS
        $this->mail->Password = 'your-app-password';         // UPDATE THIS
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;
        $this->mail->CharSet = 'UTF-8';
    }
    
    public function sendAlbumShareNotification($receiverEmail, $receiverName, $senderName, $albumName, $albumUrl, $photoCount) {
        try {
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            $this->mail->setFrom('your-email@gmail.com', 'Photo Sharing App');
            $this->mail->addAddress($receiverEmail, $receiverName);
            $this->mail->isHTML(true);
            $this->mail->Subject = "$senderName shared an album with you";
            $this->mail->Body = $this->getAlbumTemplate($receiverName, $senderName, $albumName, $albumUrl, $photoCount);
            $this->mail->AltBody = "$senderName has shared the album '$albumName' ($photoCount photos) with you. View: $albumUrl";
            $this->mail->send();
            return ['success' => true, 'message' => 'Email sent successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $this->mail->ErrorInfo];
        }
    }
    
    public function sendPhotoShareNotification($receiverEmail, $receiverName, $senderName, $photoCount, $viewUrl) {
        try {
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            $this->mail->setFrom('your-email@gmail.com', 'Photo Sharing App');
            $this->mail->addAddress($receiverEmail, $receiverName);
            $this->mail->isHTML(true);
            $photoText = $photoCount == 1 ? 'photo' : 'photos';
            $this->mail->Subject = "$senderName shared $photoCount $photoText with you";
            $this->mail->Body = $this->getPhotoTemplate($receiverName, $senderName, $photoCount, $viewUrl);
            $this->mail->AltBody = "$senderName has shared $photoCount $photoText with you. View: $viewUrl";
            $this->mail->send();
            return ['success' => true, 'message' => 'Email sent successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $this->mail->ErrorInfo];
        }
    }
    
    private function getAlbumTemplate($receiverName, $senderName, $albumName, $albumUrl, $photoCount) {
        $photoText = $photoCount == 1 ? 'photo' : 'photos';
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='margin: 0; padding: 0; font-family: Arial, sans-serif;'>
            <div style='max-width: 600px; margin: 0 auto; background: #f4f4f4; padding: 20px;'>
                <div style='background: #4CAF50; color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;'>
                    <h1 style='margin: 0; font-size: 28px;'>📸 Album Shared!</h1>
                </div>
                <div style='background: white; padding: 40px; border-radius: 0 0 8px 8px;'>
                    <p style='font-size: 16px; color: #333;'>Hi <strong>$receiverName</strong>,</p>
                    <p style='font-size: 16px; color: #555; line-height: 1.6;'>
                        <strong>$senderName</strong> has shared an album with you!
                    </p>
                    <div style='background: #f9f9f9; padding: 20px; border-radius: 5px; margin: 20px 0;'>
                        <p style='margin: 5px 0; color: #333;'><strong>Album Name:</strong> $albumName</p>
                        <p style='margin: 5px 0; color: #333;'><strong>Total Photos:</strong> $photoCount $photoText</p>
                    </div>
                    <div style='text-align: center; margin-top: 30px;'>
                        <a href='$albumUrl' style='display: inline-block; padding: 15px 40px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: bold;'>View Album</a>
                    </div>
                    <p style='margin-top: 40px; font-size: 12px; color: #999; text-align: center;'>
                        You received this email because someone shared photos with you.
                    </p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getPhotoTemplate($receiverName, $senderName, $photoCount, $viewUrl) {
        $photoText = $photoCount == 1 ? 'photo' : 'photos';
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='margin: 0; padding: 0; font-family: Arial, sans-serif;'>
            <div style='max-width: 600px; margin: 0 auto; background: #f4f4f4; padding: 20px;'>
                <div style='background: #2196F3; color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;'>
                    <h1 style='margin: 0; font-size: 28px;'>📷 Photos Shared!</h1>
                </div>
                <div style='background: white; padding: 40px; border-radius: 0 0 8px 8px;'>
                    <p style='font-size: 16px; color: #333;'>Hi <strong>$receiverName</strong>,</p>
                    <p style='font-size: 16px; color: #555; line-height: 1.6;'>
                        <strong>$senderName</strong> has shared <strong>$photoCount $photoText</strong> with you!
                    </p>
                    <div style='text-align: center; margin-top: 30px;'>
                        <a href='$viewUrl' style='display: inline-block; padding: 15px 40px; background: #2196F3; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: bold;'>View Photos</a>
                    </div>
                    <p style='margin-top: 40px; font-size: 12px; color: #999; text-align: center;'>
                        You received this email because someone shared photos with you.
                    </p>
                </div>
            </div>
        </body>
        </html>";
    }
}

// ============================================
// USAGE EXAMPLES
// ============================================

// 1. Connect to database
$db = new Database();
$conn = $db->connect();

// 2. Create additional tables (only once)
$setup = new DatabaseSetup($conn);
$setup->createTables();

// 3. Initialize managers
$userManager = new UserManager($conn);
$emailNotifier = new EmailNotifier();
$photoSharing = new PhotoSharing($conn, $emailNotifier);

// 4. Example: Get all users from user_master
echo "\n--- All Users ---\n";
$users = $userManager->getAllUsers();
foreach ($users as $user) {
    echo "ID: {$user['id']}, Name: {$user['name']}, Email: {$user['email']}\n";
}

// 5. Example: Search users
echo "\n--- Search Users ---\n";
$searchResults = $userManager->searchUsers('parmar');
print_r($searchResults);

// 6. Example: Share album (sender_id=37, receivers=[38,39])
echo "\n--- Share Album ---\n";
$result = $photoSharing->shareAlbum(
    1,          // Album ID
    37,         // Sender ID (Parth Parmar)
    [38, 39]    // Receiver IDs (dev, bhargav) - emails fetched automatically
);
print_r($result);

// 7. Example: Share photos (sender_id=37, receivers=[40])
echo "\n--- Share Photos ---\n";
$result = $photoSharing->sharePhotos(
    [1, 2, 3],  // Photo IDs
    37,         // Sender ID
    [40]        // Receiver IDs (sakshi) - email fetched automatically
);
print_r($result);

// 8. Example: Get shared albums for user 38
echo "\n--- Shared Albums for User 38 ---\n";
$sharedAlbums = $photoSharing->getSharedAlbums(38);
print_r($sharedAlbums);

// 9. Example: Get user by email
echo "\n--- Get User by Email ---\n";
$user = $userManager->getUserByEmail('psparmar2005@email.com');
print_r($user);
?>