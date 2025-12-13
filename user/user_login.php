<?php
include "../INCLUDE/connection.php";


$con = new mysqli($servername, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// --- Handle login form submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    if ($email === "" || $pass === "") {
        $error = "Please fill all fields.";
    } else {
        // Use prepared statements for safety
        $stmt = $con->prepare("SELECT * FROM user_master WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $pass);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if ((int)$row['status'] === 1) {
                // ✅ Allowed to login
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                header("Location: user_dashboard.php");
                exit();
            } else {
                $error = "❌ Your login access has been blocked by the admin.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        $stmt->close();
    }
}
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login | Your Album's</title>
    <link rel="stylesheet" href="u_login.css">
    
    <script>
        function validateForm() {
            const email = document.getElementById("email").value.trim();
            const password = document.getElementById("password").value.trim();

            if (!email.includes("@") || !email.endsWith("@gmail.com")) {
                alert("Please enter a valid Gmail address (must end with @gmail.com).");
                return false;
            }

            if (password === "") {
                alert("Password cannot be empty.");
                return false;
            }

            if (password.length > 8) {
                alert("Password cannot be greater than 8 characters.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
    <div class="login-box">
        <h1>👥 User Login</h1>

        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="ajax/fetch.php" method="post" onsubmit="return validateForm()">
            <div class="input-group">
                <label for="email">Email ID</label>
                <input type="email" id="email" name="email" placeholder="Enter your email">
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password">
            </div>

          <div class="a1">
        <input type="submit" name="submit" value="Log In">
      </div>

            <div class="register-link">
                Don't have an account? <a href="user_registration.php">Register</a>
            </div>
        </form>
    </div>
</body>
</html>
