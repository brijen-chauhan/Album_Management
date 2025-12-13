<?php
    $servername = "localhost";
    $username = "root";
    $password = ""; 
    $dbname = "admin_login";
    $con =  mysqli_connect($servername, $username, $password, $dbname);

    if(isset($_POST["submit"])){
        $name= $_POST["name"];
        $contact= $_POST["contact_no"];
        $gender= $_POST["gender"];
        $address= $_POST["address"];
        $email= $_POST["email"];
        $password= $_POST["password"];
    
    
    $sql = "INSERT INTO user_reg(name,contact,gender,email,address,password)values('$name','$contact','$gender','$email','$address','$password')";
    mysqli_query($con,$sql); 
    }
     if(isset($_POST["update"])){
        $name= $_POST["name"];
        $contact= $_POST["contact_no"];
        $gender= $_POST["gender"];
        $address= $_POST["address"];
        $email= $_POST["email"];
        $password= $_POST["password"];
        
         $sql = "INSERT INTO user_reg(name,contact,gender,email,address,password)values('$name','$contact','$gender','$email','$address','$password')";
    mysqli_query($con,$sql);
     }
?>