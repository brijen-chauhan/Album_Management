<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];   
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "UPDATE user_master SET name='$name', email='$email',contact='$contact', address='$address', gender='$gender' password='$password' WHERE id=$id";

    if (mysqli_query($con, $sql)) {
        echo "Record updated successfully.";
        header("Location: user_registration.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>
<form>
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
    <input type="password" id="password" name="password" placeholder="Create Password" value="<?php echo $password; ?>">
  </div>

  <div class="efg">
    <p>CONFIRM PASSWORD</p>
    <input type="password" id="confirmpassword" name="c_password" placeholder="Confirm Password" value="<?php echo $c_password; ?>">
  </div>

  <div class="a1">
    <?php if ($id): ?>
      <input type="submit" name="update" value="Update">
    <?php else: ?>
      <input type="submit" name="submit" value="Register">
    <?php endif; ?>
  </div>
</form>
