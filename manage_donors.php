
<?php
session_start();
include("db.php");

// database connection file

// ✅ Step 1: Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Step 2: Handle Approve / Delete actions
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if($action == "approve") {
        $sql = "UPDATE donors SET status='Approved' WHERE donor_id=$id";
    }elseif($action == "delete") {
        $sql = "UPDATE donors SET status='Rejected' WHERE donor_id=$id";
    }
    mysqli_query($connect, $sql);
    header("Location: manage_donors.php"); // refresh page
    exit();
}

// ✅ Step 3: Fetch all donors
$result = mysqli_query($connect, "SELECT * FROM donors");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Donors</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px auto; }
        th, td { padding: 10px; border: 1px solid #333; text-align: center; }
        th { background: #f44336; color: white; }
        a { padding: 6px 12px; text-decoration: none; border-radius: 4px; }
        .approve { background: green; color: white; }
        .delete { background: red; color: white; }


.logout {
            margin-top: 20px;
            margin-right:65px;
            text-align:right;
        }
        .logout a {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: bold;
        }

         .btn {
            margin-top: 30px;
        }
        .btn a {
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
        .btn a:hover {
            background: #0056b3;
        }

    </style>
</head>
<body>
    <h2 align="center">🩸 Manage Donors</h2>
    <div class="logout">
        <a href="logout.php">🚪 Logout</a>
    </div>

    <a href="manage_requests.php" class="btn">requests</a>  <a href="admin_dashboard.php" class="btn"s>admin dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Blood Group</th>
            <th>City</th>
            <th>Contact</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['donor_id']; ?></td>
            <td><?php echo $row['fullName']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['blood_type']; ?></td>
            <td><?php echo $row['donation_location']; ?></td>
            <td><?php echo $row['phone_no']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php if($row['status'] == "Pending") { ?>
                    <a href="?action=approve&id=<?php echo $row['donor_id']; ?>" class="approve">Approve</a>
                <?php } ?>
                <a href="?action=delete&id=<?php echo $row['donor_id']; ?>" class="delete">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>


