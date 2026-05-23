
<?php
session_start();
include("db.php");

// ✅ Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            text-align: center;
            padding: 50px;
        }
        h1 {
            color: #333;
        }
        .menu {
            margin-top: 30px;
        }
        .menu a {
            display: inline-block;
            margin: 15px;
            padding: 15px 30px;
            font-size: 18px;
            text-decoration: none;
            color: white;
            background: #007bff;
            border-radius: 8px;
            transition: 0.3s;
        }
        .menu a:hover {
            background: #0056b3;
        }
        .logout {
            margin-top: 40px;
        }
        .logout a {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>Welcome, Admin!</h1>
    <p>Select an option below:</p>

    <div class="menu">
        <a href="manage_donors.php">👥 Manage Donors</a>
        <a href="manage_requests.php">📝 Manage Requests</a>
    </div>

    <div class="logout">
        <a href="logout.php">🚪 Logout</a>
    </div>

</body>
</html>
