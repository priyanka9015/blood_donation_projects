<?php
session_start();
include("db.php"); // your database connection file

// ✅ Step 1: Check if admin is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Step 2: Handle Approve / Reject actions
if(isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if($action == "approve") {
        $sql = "UPDATE blood_requests SET status='Approved' WHERE request_id=$id";
    } elseif($action == "reject") {
        $sql = "UPDATE blood_requests SET status='Rejected' WHERE request_id=$id";
    }
    mysqli_query($connect, $sql);
    header("Location: manage_requests.php"); // refresh page
    exit();
}

// ✅ Step 3: Fetch all requests
$result = mysqli_query($connect, "SELECT * FROM blood_requests");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Blood Requests</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px auto; }
        th, td { padding: 10px; border: 1px solid #333; text-align: center; }
        th { background: #f44336; color: white; }
        a { padding: 6px 12px; text-decoration: none; border-radius: 4px; }
        .approve { background: green; color: white; }
        .reject { background: red; color: white; }
    </style>
</head>
<body>
    <h2 align="center">🩸 Manage Blood Requests</h2>   <a href="manage_donors.php">Donors</a> <a href="admin_dashboard.php">admin dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Patient Name</th>
            <th>Blood Group</th>
            <th>Hospital</th>
            <th>City</th>
            <th>Contact</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['request_id']; ?></td>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['blood_group']; ?></td>
            <td><?php echo $row['hospital']; ?></td>
            <td><?php echo $row['city']; ?></td>
            <td><?php echo $row['contact']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php if($row['status'] == "Pending") { ?>
                    <a href="?action=approve&id=<?php echo $row['request_id']; ?>" class="approve">Approve</a>
                    <a href="?action=reject&id=<?php echo $row['request_id']; ?>" class="reject">Reject</a>
                <?php } else { ?>
                    <b><?php echo $row['status']; ?></b>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

