<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Album_Management";

$con = mysqli_connect($servername, $username, $password, $dbname);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "UPDATE user_master SET name='$name', email='$email', password='$password' WHERE id=$id";

    if (mysqli_query($con, $sql)) {
        echo "Record updated successfully.";
        header("Location: user_registration.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($con);
    }
}
?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>

    <label>Password:</label>
    <input type="password" name="password" value="<?php echo $row['password']; ?>"><br>

    <input type="submit" name="update" value="Update">
</form>
