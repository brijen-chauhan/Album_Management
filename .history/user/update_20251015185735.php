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
<link rel="stylesheet" href="user_registration.css">
<form action="ajax/user_reg_db.php" onsubmit="return validateForm()" method="post">
    <div class="h">
      <h1>REGISTRATION PAGE</h1>
    </div>

    <div class="container">
      <div class="form-title">Registration</div>
<input type="hidden" name="id" value="<?php echo $id; ?>">


      <div class="abc">
        <p>ENTER YOUR NAME</p>
        <input type="text" id="name" name="name" placeholder="Enter Your Full Name" value="<?php echo htmlspecialchars($row['name']);?>">
      </div>

      <div class="bcd">
        <p>ENTER YOUR CONTACT NO</p>
        <input type="number" id="contact" name="contact_no" placeholder="Enter Your Contact Number" value="<?php echo htmlspecialchars($row['contact']);?>">
      </div>

      <div class="ghi">
        <p>SELECT YOUR GENDER</p>
        <select name="gender" id="gender" value="<?php echo htmlspecialchars($row['gender']);?>">
          <option value="">--Select Gender--</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
      </div>

      <div class="hij">
        <p>ENTER YOUR EMAIL_ID</p>
        <input type="email" id="email" name="email" placeholder="Enter Your Email Address" value="<?php echo htmlspecialchars($row['email']);?>">
      </div>

      <div class="cde">
        <p>ENTER YOUR ADDRESS</p>
        <input type="text" id="address" name="address" placeholder="Enter Your Address"value="<?php echo htmlspecialchars($row['address']);?>">
      </div>

      <div class="def">
        <p>ENTER YOUR PASSWORD</p>
        <input type="password" id="password" name="password" placeholder="Create Password" value="<?php echo htmlspecialchars($row['password']);?>">
      </div>

      <div class="efg">
        <p>CONFIRM PASSWORD</p>
        <input type="password" id="confirmpassword" name="c_password" placeholder="Confirm Password" value="<?php echo htmlspecialchars($row['c_password']);?>">
      </div>

      <div class="a1">
        <input type="submit" name="submit" value="Register">
      </div>
    </div>

</form>
