<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['fullname'];
    $Pass  = $_POST['password'];
}

    // Query to check user
  
$stmt = $connect->prepare("SELECT * FROM register WHERE fullname=? AND password=?");
$stmt->bind_param("ss", $user, $Pass);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    echo "<script>alert('Login Successful'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Invalid Email or Password'); window.location='login.php';</script>";
}

?>


