<?php
include '../../INCLUDE/backbutton.php';
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";
$con = mysqli_connect($servername, $username, $password, $dbname);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details by ID
$query = "SELECT * FROM user_master WHERE id = '$user_id'";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['name'];
    $contact = $row['contact'];
    $gender = $row['gender'];
    $address = $row['address'];
    $email = $row['email'];
    $password = $row['password'];
} else {
    echo "User not found.";
    exit;
}

// Handle update
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $contact = mysqli_real_escape_string($con, $_POST['contact_no']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $update = "UPDATE user_master 
               SET name='$name',
                   contact='$contact',
                   gender='$gender',
                   address='$address',
                   email='$email',
                   password='$password'
               WHERE id='$user_id'";

    if (mysqli_query($con, $update)) {
        $_SESSION['user_email'] = $email; // update session email too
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
  <form action="" method="post">
    <div class="h">
      <h1>UPDATE YOUR DETAILS</h1>
    </div>

    <div class="container">
      <div class="form-title">Update Info</div>

      <div class="abc">
        <p>ENTER YOUR NAME</p>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
      </div>

      <div class="bcd">
        <p>ENTER YOUR CONTACT NO</p>
        <input type="number" name="contact_no" value="<?php echo htmlspecialchars($contact); ?>" required>
      </div>

      <div class="ghi">
        <p>SELECT YOUR GENDER</p>
        <select name="gender" required>
          <option value="">--Select Gender--</option>
          <option value="male" <?php if($gender == "male") echo "selected"; ?>>Male</option>
          <option value="female" <?php if($gender == "female") echo "selected"; ?>>Female</option>
        </select>
      </div>

      <div class="hij">
        <p>EMAIL ID</p>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
      </div>

      <div class="cde">
        <p>ENTER YOUR ADDRESS</p>
        <input type="text" name="address" value="<?php echo htmlspecialchars($address); ?>" required>
      </div>

      <div class="def">
        <p>ENTER YOUR PASSWORD</p>
        <input type="password" name="password" value="<?php echo htmlspecialchars($password); ?>" required>
      </div>

      <div class="a1">
        <input type="submit" name="update" value="Update">
      </div>
    </div>
  </form>
</body>
</html>
