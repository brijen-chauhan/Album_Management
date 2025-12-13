<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = "";
$name = "";
$contact = "";
$address = "";
$gender = "";
$email = "";
$password_field = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM user_master WHERE id=$id";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        $name = $row['name'];
        $contact = $row['contact'];
        $address = $row['address'];
        $gender = $row['gender'];
        $email = $row['email'];
        $password_field = $row['password'];
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $contact = $_POST['contact_no'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password_field = $_POST['password'];

    $sql = "UPDATE user_master 
            SET name='$name', email='$email', contact='$contact', address='$address', gender='$gender', password='$password_field' 
            WHERE id=$id";

    if (mysqli_query($con, $sql)) {
        header("Location: user_registration.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>

<link rel="stylesheet" href="user_registration.css">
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
                <option value="male" <?php if ($gender=="male") echo "selected"; ?>>Male</option>
                <option value="female" <?php if ($gender=="female") echo "selected"; ?>>Female</option>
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
