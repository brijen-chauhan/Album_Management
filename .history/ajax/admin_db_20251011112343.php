<?php
    $servername = "localhost";
    $username = "root";
    $database = "Album_Management";
    $password = "";
    $con = mysqli_connect($servername, $username, $password, $database);
    if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}
 
     if(isset($_POST["submit"])){
        $email = $_POST["email"];
        $password = $_POST["pass"];
        
    }
        $sql = "INSERT INTO  admin(Email_id,Password_id)values('$email','$password')";
        mysqli_query($con, $sql);
    
 header("location:../admin/admin_dashbord.php");
    ?>