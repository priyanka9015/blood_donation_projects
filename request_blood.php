<?php
include("db.php"); // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $_POST['patient_name'];
    $blood_group  = $_POST['blood_group'];
    $hospital     = $_POST['hospital'];
    $city         = $_POST['city'];
    $contact      = $_POST['contact'];

    // Insert request into table
    $sql = "INSERT INTO blood_requests (patient_name, blood_group, hospital, city, contact, status) 
            VALUES ('$patient_name', '$blood_group', '$hospital', '$city', '$contact', 'Pending')";

    if (mysqli_query($connect, $sql)) {
        echo "<script>alert('Blood Request Submitted! Wait for Admin Approval.');</script>";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Request Form</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container {
            width: 450px; margin: 50px auto; background: white; padding: 25px;
            border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; color: #b71c1c; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select {
            width: 100%; padding: 10px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            width: 100%; padding: 12px; margin-top: 15px;
            background: #b71c1c; color: white; border: none;
            border-radius: 5px; font-size: 16px; cursor: pointer;
        }
        button:hover { background: #8e0000; }
    </style>
</head>
<body>
     <?php include 'menu.php';?>
    <div class="container">
        <h2>🩸 Blood Request Form</h2>
        <form method="POST">
            <label>Patient Name</label>
            <input type="text" name="patient_name" required>

            <label>Blood Group</label>
            <select name="blood_group" required>
                <option value="">--Select--</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>
            </select>

            <label>Hospital Name</label>
            <input type="text" name="hospital" required>

            <label>City</label>
            <input type="text" name="city" required>

            <label>Contact Number</label>
            <input type="text" name="contact" required>

            <button type="submit">Submit Request</button>
        </form>
    </div>
</body>
</html>
