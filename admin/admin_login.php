<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Your Album's</title>
    <link rel="stylesheet" href="a_login.css">
    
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
        <h1>👥 Admin Login</h1>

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

           
        </form>
    </div>
</body>
</html>


