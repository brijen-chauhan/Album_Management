<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['email'], $_POST['password'])) {
  $email = $_POST['email'];
  $pass = $_POST['password'];

  
  $sql = "SELECT * FROM user_master WHERE email='$email' AND password='$pass'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();


    if ((int)$row['status'] === 1) {
      echo "✅ Login successful!";
    } else {
      echo "❌ Login blocked by admin.";
      exit;
    }
  } else {
    echo "Invalid email or password.";
    exit;
  }
}
?>


<!DOCTYPE html>
    <HTML>
    <HEAD>
        <meta charset="UTF-8">
        <meta name="viewport"content="width=device-width,initial-scale=1.0">
    <TITLE>Your Album'S</TITLE>
    <link rel="STYLESHEET" href="u_login.css">
    <body>
        
  <script>
    function validateForm() {
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();

    
      if (!email.includes("@") || !email.endsWith("@email.com")) {
        alert("Please enter a valid email (must contain at the end with @email.com)");
        return false;
      }


    if (password === "") {
        alert("Password cannot be empty");
        return false;
      }
    
     else if (password.length > 8){
        alert("password can not be graterthan 8 character");
        return false;

    }
    }
    // Clear form when coming from logout or back navigation
    window.addEventListener("pageshow", function (event) {
      if (event.persisted) {
        document.getElementById("email").value = "";
        document.getElementById("password").value = "";
      }
    });

    // Prevent caching
    window.addEventListener("beforeunload", function () {
      // Clear sensitive data
      document.getElementById("email").value = "";
      document.getElementById("password").value = "";
    });
  </script>
  <form action="ajax/fetch.php" onsubmit="return validateForm()" method="post">
        <div class="h">
        <h1>User_Log-In</h1>
        </div>
        <div class="container">
            <div class="form-title">User Log-In</div>

                <div class="abc">
                    <p>Enter Your Email_Id...</p>
                <input  type="email"id="email" name="email" placeholder="Enter Your Email Address">                          
                </div>
            <div class="bcd">
                <p>Enter Password...</p>
                <input type="password" id="password" name="password" placeholder="Enter Password">
            </div>
        
        <div class="a1">
          <input type="submit" name="submit" value="Log-In">
        </div>
        <div class="register-link-container">
            <p>DON'T HAVE ANY ACCOUNT?
                <a href="user_registration.php">REGISTER</a>
            </p>
        </div>
    </div>
    </form>
    </body>
    </HEAD>
    </HTML>