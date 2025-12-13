<?php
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
    
    
    $sql = "INSERT INTO user_master(name,contact,gender,email,address,password)values('$name','$contact','$gender','$email','$address','$password')";
    mysqli_query($con,$sql); 
    }
    if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $contact = $_POST['contact_no'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    $sql = "UPDATE user_registration 
            SET name='$name', contact_no='$contact', gender='$gender', 
                email='$email', address='$address', password='$password' 
            WHERE id=$id";
    mysqli_query($con, $sql);
    echo "Updated Successfully!";
}

header("location:../user_login.php");
?>