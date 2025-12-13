<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Admin Login</title>
  <link rel="stylesheet" href="a_login.css">
</head>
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
  </script>
  <form action="ajax/fetch.php" onsubmit="return validateForm()" method="post">
    <div class="container">
      <div class="h">
        <h1>Admin Log-in</h1>
      </div>
      <div class="form-group">
        <input type="email" id="email" name="email" placeholder="Enter Your Email ID...">
      </div>
      <div class="form-group">
        <input type="password" id="password" name="password" placeholder="Enter Password...">
      </div>
      <div class="a1">
        <input type="submit" name="submit" href="admin_dashbord.php" value="Log In">
      </div>
    </div>
  </form>
</body>
</html>
