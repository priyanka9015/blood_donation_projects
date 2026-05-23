<?php
include "db.php";

$Name = $_POST['fullname'];
$Email = $_POST['email'];
$Phone = $_POST['phone'];
$Pass = $_POST['password'];

$Query = "INSERT INTO `register` (`fullname`, `email`, `phone`, `password`) 
          VALUES ('$Name', '$Email', '$Phone', '$Pass')";

if (mysqli_query($connect, $Query)) {
    echo "<script>alert('Account Has Been Created');window.location='login.php';</script>";
} else {
    die("Error: " . mysqli_error($conn));
}
?>
