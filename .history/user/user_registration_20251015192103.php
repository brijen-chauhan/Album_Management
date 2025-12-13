<?php
session_start();
include '../INCLUDE/backbutton.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $username, $password, $dbname);
if (!$con) die("Connection failed: " . mysqli_connect_error());

// Variables
$id = "";
$name = "";
$contact = "";
$gender = "";
$email = "";
$address = "";
$password_field = "";

// Get user id from session or URL
if (isset($_SESSION['user_id'])) $id = $_SESSION['user_id'];
if (isset($_GET['id'])) $id = $_GET['id'];

// Fetch user data
if ($id) {
    $sql = "SELECT * FROM user_master WHERE id=$id";
    $result = mysqli_query($con, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $name = $row['name'];
        $contact = $row['contact'];
        $gender = $row['gender'];
        $email = $row['email'];
        $address = $row['address'];
        $password_field = $row['password'];
    }
}

// Handle form submission
if (isset($_POST['submit']) || isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $contact = $_POST['contact_no'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password_field = $_POST['password'];

    if ($id) {
        $sql = "UPDATE user_master 
                SET name='$name', email='$email', contact='$contact', address='$address', gender='$gender', password='$password_field' 
                WHERE id=$id";
        $msg = "updated";
    } else {
        $sql = "INSERT INTO user_master (name, contact, gender, email, address, password) 
                VALUES ('$name','$contact','$gender','$email','$address','$password_field')";
        $msg = "registered";
    }

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('User $msg successfully'); window.location='user_registration.php?id=$id';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    if (name === "") { alert("Please enter your name"); return false; }
    if (contact === "") { alert("Please enter your contact number"); return false; }
    if (contact.length > 10) { alert("Contact number cannot be greater than 10 digits"); return false; }
    if (gender === "") { alert("Please select your gender"); return false; }
    if (!email.includes("@") || !email.endsWith("@email.com")) { alert("Please enter a valid email (must end with @email.com)"); return false; }
    if (address === "") { alert("Please enter your address"); return false; }
    if (password === "") { alert("Please enter your password"); return false; }
    if (password.length > 8) { alert("Password cannot be greater than 8 characters"); return false; }
    if (password !== confirmpassword) { alert("Passwords do not match"); return false; }

    return true;
}
</script>

<form onsubmit="return validateForm()" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <div class="container">
        <div class="form-title">Registration</div>

        <div class="abc">
            <p>ENTER YOUR NAME</p>
            <input type="text" id="name" name="name" placeholder="Enter Your Full Name" value="<?php echo $name; ?>">
        </div>

        <div class="bcd">
            <p>ENTER YOUR CONTACT NO</p>
            <input type="number" id="contact" name="contact_no" placeholder="Enter Your Contact Number" value="<?php echo $contact; ?>">
        </div>

        <div class="ghi">
            <p>SELECT YOUR GENDER</p>
            <select name="gender" id="gender">
                <option value="">--Select Gender--</option>
                <option value="male" <?php if($gender=="male") echo "selected"; ?>>Male</option>
                <option value="female" <?php if($gender=="female") echo "selected"; ?>>Female</option>
            </select>
        </div>

        <div class="hij">
            <p>ENTER YOUR EMAIL_ID</p>
            <input type="email" id="email" name="email" placeholder="Enter Your Email Address" value="<?php echo $email; ?>">
        </div>

        <div class="cde">
            <p>ENTER YOUR ADDRESS</p>
            <input type="text" id="address" name="address" placeholder="Enter Your Address" value="<?php echo $address; ?>">
        </div>

        <div class="def">
            <p>ENTER YOUR PASSWORD</p>
            <input type="password" id="password" name="password" placeholder="Create Password" value="<?php echo $password_field; ?>">
        </div>

        <div class="efg">
            <p>CONFIRM PASSWORD</p>
            <input type="password" id="confirmpassword" name="c_password" placeholder="Confirm Password" value="<?php echo $password_field; ?>">
        </div>

        <div class="a1">
            <?php if ($id): ?>
                <input type="submit" name="update" value="Update">
            <?php else: ?>
                <input type="submit" name="submit" value="Register">
            <?php endif; ?>
        </div>
    </div>
</form>
</body>
</html>
