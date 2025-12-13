<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Album_Management";
    $con = mysqli_connect($servername, $username, $password, $dbname);

    if(isset($_POST["submit"])){
        $email = $_POST["email"];
        $password = $_POST["password"];
    }
       $querry = mysqli_query( $con,"SELECT email,password FROM user_master");
       $row = mysqli_fetch_array($querry);
?>
