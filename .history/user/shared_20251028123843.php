<?php
include("../INCLUDE/backbutton.php");
include("../INCLUDE/connection.php");
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shared Album</title>
    <link rel="stylesheet" href="creat.css">
    <style>
        body { font-family: Arial; background: #f2f2f2; padding: 40px; }
        form { background: white; padding: 20px; max-width: 400px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        input { width: 50%; padding: 8px; margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; background: white; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
    <nav>
        <p>Shared_Album</p>
        <ul>
            <li><a href="#">How_To_Use</a></li>
            <li><a href="#">Contact_Us</a></li>
            <li>
                <div class="logo">
                    <img src="profile.png" id="profile-trigger">
                    <div id="dropdown-menu" class="dropdown-menu">
                        <a href="ajax/update.php" class="dropdown-item">Update</a>
                        <a href="user_login.php" class="dropdown-item log-out">Log Out</a>
                    </div>
                </div>
            </li>
        </ul>
    </nav>

    <h2>Shared_Album</h2>
