<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Album'S Dashboard</title>
    <link rel="stylesheet" href="admin_dashbord.css">
</head>
<body>
    <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <li><a href="#">Manage_User</a></li>
            <li><a href="#">My Albums</a></li>
        </ul>
    </div>

    <div class="main-content">
        <nav>
            <div class="nav-brand">
                <p>Your Album's Dashboard</p>
            </div>
            <a href="admin_login.php" class="logout-button">Log Out</a>
        </nav>
        
        <div class="dashboard-container">
            <h2>Album Data Summary</h2>
            <table>
                <tr>
                    <th>User Name</th>
                    <th>Album Name</th>
                    <th>Shared Album</th>
                    <th>Expire Date</th>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>