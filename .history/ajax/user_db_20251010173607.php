<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "admin_login";
$conn =  mysqli_connect($servername, $username, $password, $database);
$sql = "SELECT * FROM user_login where Email_id = '$email'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    if(password_verify("$password", $row["Password_id"])){  }
 else  echo "<script>incorrect password</script>" ;
}
else echo "<script>alert('register firest');

            window.location.href='../user/user_registration.php';
</script>";
if(isset($_POST["submit"])){
    $email = $_POST["email"];
    $password = $_POST["password"];
}
$sql = "INSERT INTO user_login (Email_id,Password_id)values('$email','$password')";
mysqli_query($conn, $sql);

?>