<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

include '../INCLUDE/connection.php'; 

// === Handle create competition ===
if (isset($_POST['create'])) {
    $title = $con->real_escape_string($_POST['title']);
    $desc = $con->real_escape_string($_POST['description']);
    $date = $con->real_escape_string($_POST['date']);
    $query = "INSERT INTO competitions (title, description, date, is_published) VALUES ('$title', '$desc', '$date', 0)";
    $con->query($query);
    header("Location: manage_competition.php");
    exit;
}

// === Handle delete competition ===
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $con->query("DELETE FROM competition_entries WHERE competition_id = $id");
    $con->query("DELETE FROM competitions WHERE competition_id = $id");
    header("Location: manage_competition.php");
    exit;
}

// === Handle toggle publish ===
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $con->query("UPDATE competitions SET is_published = 1 - is_published WHERE competition_id = $id");
    header("Location: manage_competition.php");
    exit;
}

// === Fetch competitions ===
$result = $con->query("SELECT * FROM competitions ORDER BY competition_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Competitions</title>
  <link rel="stylesheet" href="../CSS/admin_dashbord.css">
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f5f8ff; }
    .main-content { margin-left: 230px; padding: 20px; margin-top: 60px; }
    h2 { text-align: center; }

   
        nav {
  position: fixed;
  top: 0;
  left: 0;
  width: 95%;
  height: 70px;
  background: antiquewhite;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 40px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  z-index: 1000;
}
.nav-brand {
    display: flex;
    align-items: center;
}

.nav-brand p {
    font-size: 1.4em;
    font-weight: bold;
    margin: 0;
    color: #5cb85c;
}

.logout-button {
    text-decoration: none;
    color: white;
    background-color: #ff4d4d;
    padding: 8px 15px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.logout-button:hover {
    background-color: #cc0000;
}
    .sidebar {
      position: fixed;
      top: 60px;
      left: 0;
      width: 230px;
      height: calc(100vh - 60px);
      background: antiquewhite;
      padding-top: 20px;
      box-shadow: 2px 0 6px rgba(0,0,0,0.1);
    }
    .sidebar h1 {
      text-align: center;
      font-size: 22px;
      border-bottom: 1px solid rgba(0,0,0,0.2);
      margin-bottom: 10px;
      padding-bottom: 10px;
    }
    .sidebar ul { list-style: none; padding: 0; }
    .sidebar ul li { margin: 10px 0; }
    .sidebar ul li a {
      color: black;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
      transition: 0.3s;
      font-size: 16px;
    }
    .sidebar ul li a:hover { background-color: #1abc9c; border-radius: 4px; }

    form {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 30px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      width: 80%;
      margin-left: auto;
      margin-right: auto;
    }
    input, textarea, button {
      width: 98%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      background: #007BFF;
      color: #fff;
      border: none;
      cursor: pointer;
      transition: 0.3s;
      width: 50%;
      display: block;
      margin: 10px auto;
    }
    button:hover { background: #0056b3; }

    table {
      width: 90%;
      margin: 0 auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #007bff;
      color: white;
      text-transform: uppercase;
      font-size: 14px;
    }
    tr:hover { background: #f1f9ff; }
    .participants-row td { background: #f9f9f9; }

    .photo-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 15px;
    }
    .photo-card {
      text-align: center;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      padding: 8px;
    }
    .photo-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <nav>
    <div class="nav-brand">
      <p>Admin Dashboard</p>
    </div>
    <a href="admin_login.php" class="logout-button">Log Out</a>
  </nav>

  <div class="sidebar">
    <h1>Menu</h1>
    <ul>
      <li><a href="admin_dashbord.php">Dashboard</a></li>
      <li><a href="announcement.php">Announcement</a></li>
      <li><a href="manage_user.php">manage_user</a>
    </ul>
  </div>

  <div class="main-content">
    <h2>Manage Competitions</h2>

    <form method="POST">
      <input type="text" name="title" placeholder="Competition Title" required>
      <textarea name="description" placeholder="Description" required></textarea>
      <input type="date" name="date" required>
      <button type="submit" name="create">Add Competition</button>
    </form>

    <table id="competitionTable">
      <tr>
        <th>Title</th>
        <th>Description</th>
        <th>Date</th>
        <th>Published</th>
        <th>Actions</th>
      </tr>
      <?php
      if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>" . htmlspecialchars($row['title']) . "</td>
                  <td>" . htmlspecialchars($row['description']) . "</td>
                  <td>{$row['date']}</td>
                  <td>" . ($row['is_published'] ? 'Yes' : 'No') . "</td>
                  <td>
                    <a href='?toggle={$row['competition_id']}'>Toggle Publish</a> |
                    <a href='?delete={$row['competition_id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a> |
                    <a href='#' class='view-participants' data-id='{$row['competition_id']}'>View Participants</a>
                  </td>
                </tr>
                <tr id='participants-{$row['competition_id']}' class='participants-row' style='display:none;'>
                  <td colspan='5' style='padding:10px;'></td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='5' style='text-align:center;'>No competitions found.</td></tr>";
      }
      ?>
    </table>
  </div>

  <script>
    document.querySelectorAll(".view-participants").forEach(btn => {
      btn.addEventListener("click", function(e) {
        e.preventDefault();
        const id = this.getAttribute("data-id");
        const row = document.getElementById("participants-" + id);

        if (row.style.display === "none") {
          fetch("fetch_participants.php?competition_id=" + id)
            .then(res => res.text())
            .then(data => {
              row.querySelector("td").innerHTML = data;
              row.style.display = "table-row";
            })
            .catch(() => {
              row.querySelector("td").innerHTML = "<p>Error loading participants.</p>";
              row.style.display = "table-row";
            });
        } else {
          row.style.display = "none";
        }
      });
    });
  </script>
</body>
</html>
