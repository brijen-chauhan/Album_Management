<?php
include '../INCLUDE/backbutton.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "your_database_name";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}


$id = "";
$name = "";
$contact = "";
$gender = "";
$email = "";
$address = "";
$password = "";
$c_password = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM user_registration WHERE id = $id";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $name = $row['name'];
        $contact = $row['contact_no'];
        $gender = $row['gender'];
        $email = $row['email'];
        $address = $row['address'];
        $password = $row['password'];
        $c_password = $row['password'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Registration</title>
  <link rel="stylesheet" href="user_registration.css">
</head>

<body>
  <script>
    function validateForm() {
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value.trim();
      const confirmpassword = document.getElementById("confirmpassword").value.trim();
      const name = document.getElementById("name").value.trim();
      const contact = document.getElementById("contact").value.trim();
      const address = document.getElementById("address").value.trim();
      const gender = document.querySelector("select[name='gender']").value;

       if (name === "") {
        alert("Please enter your name");
        return false;
      }
      if (contact === "") {
        alert("Please enter your contact number");
        return false;
      }

      if (contact.length > 10) {
        alert("Contact number cannot be greater than 10 digits");
        return false;
      }
       if (gender === "") {
        alert("Please select your gender");
        return false;
      }


      if (!email.includes("@") || !email.endsWith("@email.com")) {
        alert("Please enter a valid email (must end with @email.com)");
        return false;
      }
      
      if (address === "") {
        alert("Please enter your address");
        return false;
      }


      if (password === "") {
        alert("Please enter your password");
        return false;
      }

      if (password.length > 8) {
        alert("Password cannot be greater than 8 characters");
        return false;
      }

      if (password !== confirmpassword) {
        alert("Passwords do not match");
        return false;
      }
      return true;
    }
  </script>

  <form action="ajax/user_reg_db.php" onsubmit="return validateForm()" method="post">
    <div class="h">
      <h1>REGISTRATION PAGE</h1>
    </div>

    <div class="container">
      <div class="form-title">Registration</div>

      <div class="abc">
        <p>ENTER YOUR NAME</p>
        <input type="text" id="name" name="name" placeholder="Enter Your Full Name">
      </div>

      <div class="bcd">
        <p>ENTER YOUR CONTACT NO</p>
        <input type="number" id="contact" name="contact_no" placeholder="Enter Your Contact Number">
      </div>

      <div class="ghi">
        <p>SELECT YOUR GENDER</p>
        <select name="gender" id="gender">
          <option value="">--Select Gender--</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
      </div>

      <div class="hij">
        <p>ENTER YOUR EMAIL_ID</p>
        <input type="email" id="email" name="email" placeholder="Enter Your Email Address">
      </div>

      <div class="cde">
        <p>ENTER YOUR ADDRESS</p>
        <input type="text" id="address" name="address" placeholder="Enter Your Address">
      </div>

      <div class="def">
        <p>ENTER YOUR PASSWORD</p>
        <input type="password" id="password" name="password" placeholder="Create Password">
      </div>

      <div class="efg">
        <p>CONFIRM PASSWORD</p>
        <input type="password" id="confirmpassword" name="c_password" placeholder="Confirm Password">
      </div>

      <div class="a1">
        <input type="submit" name="submit" value="Register">
      </div>
    </div>
  </form>
</body>
</html>
