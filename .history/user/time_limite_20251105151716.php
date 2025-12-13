<?php

require_once '../INCLUDE/connection.php'; 

class TimeBasedShare {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    public function createAlbumShare($album_id, $owner_id, $shared_with_user_id, $duration_days) {
        $share_token = bin2hex(random_bytes(32));
        $expiry_time = date('Y-m-d H:i:s', strtotime("+$duration_days days"));
        
        $query = "INSERT INTO album_shares (album_id, owner_id, shared_with_user_id, share_token, expires_at, status, shared_at) 
                  VALUES (?, ?, ?, ?, ?, 'active', NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iiiss", $album_id, $owner_id, $shared_with_user_id, $share_token, $expiry_time);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'token' => $share_token,
                'share_link' => "view_shared_album.php?token=$share_token",
                'expires_at' => $expiry_time,
                'expires_in' => $this->getTimeRemaining($expiry_time),
                'share_id' => $this->conn->insert_id
            ];
        }
        return ['success' => false, 'error' => 'Failed to create share'];
    }
    
    public function createPhotoShare($photo_id, $owner_id, $shared_with_user_id, $duration_days) {
        $share_token = bin2hex(random_bytes(32));
        $expiry_time = date('Y-m-d H:i:s', strtotime("+$duration_days days"));
        
        $query = "INSERT INTO photo_shares (photo_id, owner_id, shared_with_user_id, share_token, expires_at, status, shared_at) 
                  VALUES (?, ?, ?, ?, ?, 'active', NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iiiss", $photo_id, $owner_id, $shared_with_user_id, $share_token, $expiry_time);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'token' => $share_token,
                'share_link' => "view_shared_photo.php?token=$share_token",
                'expires_at' => $expiry_time,
                'expires_in' => $this->getTimeRemaining($expiry_time),
                'share_id' => $this->conn->insert_id
            ];
        }
        return ['success' => false, 'error' => 'Failed to create share'];
    }
    
    public function verifyAlbumShare($token) {
        $query = "SELECT ash.*, a.* FROM album_shares ash
                  JOIN albums a ON ash.album_id = a.id
                  WHERE ash.share_token = ? AND ash.expires_at > NOW() AND ash.status = 'active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $share = $result->fetch_assoc();
            $share['expires_in'] = $this->getTimeRemaining($share['expires_at']);
            return $share;
        }
        return null;
    }
    
    public function verifyPhotoShare($token) {
        $query = "SELECT psh.*, p.* FROM photo_shares psh
                  JOIN photos p ON psh.photo_id = p.id
                  WHERE psh.share_token = ? AND psh.expires_at > NOW() AND psh.status = 'active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $share = $result->fetch_assoc();
            $share['expires_in'] = $this->getTimeRemaining($share['expires_at']);
            return $share;
        }
        return null;
    }
    
    public function getSharedAlbumPhotos($album_id) {
        $query = "SELECT * FROM photos WHERE album_id = ? ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $album_id);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    private function getTimeRemaining($expiry_time) {
        $now = new DateTime();
        $expire = new DateTime($expiry_time);
        $interval = $now->diff($expire);
        
        if ($interval->invert) {
            return 'Expired';
        }
        
        if ($interval->d > 0) {
            return $interval->d . ' day' . ($interval->d > 1 ? 's' : '') . ', ' . 
                   $interval->h . ' hour' . ($interval->h !== 1 ? 's' : '');
        }
        if ($interval->h > 0) {
            return $interval->h . ' hour' . ($interval->h !== 1 ? 's' : '') . ', ' . 
                   $interval->i . ' min';
        }
        return $interval->i . ' minute' . ($interval->i !== 1 ? 's' : '');
    }
    
    public function getUserAlbumShares($owner_id) {
        $query = "SELECT ash.*, a.album_name, um.email as shared_with_email 
                  FROM album_shares ash
                  JOIN albums a ON ash.album_id = a.id
                  JOIN user_master um ON ash.shared_with_user_id = um.id
                  WHERE ash.owner_id = ? AND ash.expires_at > NOW() AND ash.status = 'active'
                  ORDER BY ash.shared_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $owner_id);
        $stmt->execute();
        
        $shares = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($shares as &$share) {
            $share['expires_in'] = $this->getTimeRemaining($share['expires_at']);
        }
        return $shares;
    }
    
    public function getUserPhotoShares($owner_id) {
        $query = "SELECT psh.*, p.photo_name, um.email as shared_with_email 
                  FROM photo_shares psh
                  JOIN photos p ON psh.photo_id = p.id
                  JOIN user_master um ON psh.shared_with_user_id = um.id
                  WHERE psh.owner_id = ? AND psh.expires_at > NOW() AND psh.status = 'active'
                  ORDER BY psh.shared_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $owner_id);
        $stmt->execute();
        
        $shares = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($shares as &$share) {
            $share['expires_in'] = $this->getTimeRemaining($share['expires_at']);
        }
        return $shares;
    }
    
    public function revokeAlbumShare($share_id, $owner_id) {
        $query = "UPDATE album_shares 
                  SET status = 'inactive', expires_at = NOW() 
                  WHERE share_id = ? AND owner_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $share_id, $owner_id);
        
        return $stmt->execute();
    }
    
    public function revokePhotoShare($share_id, $owner_id) {
        $query = "UPDATE photo_shares 
                  SET status = 'inactive', expires_at = NOW() 
                  WHERE share_id = ? AND owner_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $share_id, $owner_id);
        
        return $stmt->execute();
    }
    
    public function extendAlbumShare($share_id, $owner_id, $additional_days) {
        $new_expiry = date('Y-m-d H:i:s', strtotime("+$additional_days days"));
        
        $query = "UPDATE album_shares 
                  SET expires_at = ? 
                  WHERE share_id = ? AND owner_id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sii", $new_expiry, $share_id, $owner_id);
        
        return $stmt->execute();
    }
    
    public function getReceivedAlbumShares($user_id) {
        $query = "SELECT ash.*, a.album_name, um.email as shared_by_email, u.name as shared_by_name
                  FROM album_shares ash
                  JOIN albums a ON ash.album_id = a.id
                  JOIN user_master um ON ash.owner_id = um.id
                  JOIN user_master u ON ash.owner_id = u.id
                  WHERE ash.shared_with_user_id = ? AND ash.expires_at > NOW() AND ash.status = 'active'
                  ORDER BY ash.shared_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $shares = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        foreach ($shares as &$share) {
            $share['expires_in'] = $this->getTimeRemaining($share['expires_at']);
        }
        return $shares;
    }
}


?>