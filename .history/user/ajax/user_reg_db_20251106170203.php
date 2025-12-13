<?php
session_start();
    $servername = "localhost";
    $username = "root";
    $password = ""; 
    $dbname = "Album_Management";
    $con =  mysqli_connect($servername, $username, $password, $dbname);

    if(isset($_POST["submit"])){
        $name= $_POST["name"];
        $contact= $_POST["contact_no"];
        $gender= $_POST["gender"];
        $address= $_POST["address"];
        $email= $_POST["email"];
        $password= $_POST["password"];
        $_SESSION["name"]=$_POST["name"];
    
    
    $sql = "INSERT INTO user_master(name,contact,gender,email,address,password)values('$name','$contact','$gender','$email','$address','$password')";
    mysqli_query($con,$sql); 
    }
    

header("location:../user_login.php");
?>