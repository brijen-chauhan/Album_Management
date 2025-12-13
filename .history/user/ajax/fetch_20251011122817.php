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
       $querry = mysql_query("SELECT * FROM user_master") or die(mysql_error("error"));
?>
