<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$con = mysqli_connect($servername, $username, $password, $dbname);

// If not logged in, redirect
if (!isset($_SESSION['email'])) {
    header("Location: user_login.php");
    exit;
}

$email = $_SESSION['email'];

// Fetch user details
$query = "SELECT * FROM user_master WHERE email = '$email'";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $id = $row["id"];
    $name = $row['name'];
    $contact = $row['contact'];
    $gender = $row['gender'];
    $address = $row['address'];
    $password = $row['password'];
} else {
    echo "User not found.";
    exit;
}

// Update logic
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $contact = $_POST['contact_no'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $update = "UPDATE user_master SET 
        name='$name',
        contact='$contact',
        gender='$gender',
        address='$address',
        password='$password',
        email='$email'
        WHERE id='$id'";

    if (mysqli_query($con, $update)) {
        echo "<script>alert('Details updated successfully!'); window.location.href='../user_dashbord.php';</script>";
    } else {
        echo "<script>alert('Error updating details.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Update Details</title>
  <link rel="stylesheet" href="../user_registration.css">
</head>

<body>
  <form action="" method="post" onsubmit="return validateForm()">
    <div class="h">
      <h1>UPDATE YOUR DETAILS</h1>
    </div>

    <div class="container">
      <div class="form-title">Update Info</div>

      <div class="abc">
        <p>ENTER YOUR NAME</p>
        <input type="text" id="name" name="name" value="<?php echo $name; ?>">
      </div>

      <div class="bcd">
        <p>ENTER YOUR CONTACT NO</p>
        <input type="number" id="contact" name="contact_no" value="<?php echo $contact; ?>">
      </div>

      <div class="ghi">
        <p>SELECT YOUR GENDER</p>
        <select name="gender" id="gender">
          <option value="">--Select Gender--</option>
          <option value="male" <?php if($gender == "male") echo "selected"; ?>>Male</option>
          <option value="female" <?php if($gender == "female") echo "selected"; ?>>Female</option>
        </select>
      </div>

      <div class="hij">
        <p>EMAIL ID</p>
        <input type="email" id="email" name="email" value="<?php echo $email; ?>" readonly>
      </div>

      <div class="cde">
        <p>ENTER YOUR ADDRESS</p>
        <input type="text" id="address" name="address" value="<?php echo $address; ?>">
      </div>

      <div class="def">
        <p>ENTER YOUR PASSWORD</p>
        <input type="password" id="password" name="password" value="<?php echo $password; ?>">
      </div>

      <div class="a1">
        <input type="submit" name="update" value="Update">
      </div>
    </div>
  </form>
</body>
</html>
