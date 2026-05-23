<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and assign form values
    $fullName =$_POST['fullName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $blood_type = $_POST['blood_type'];
    $lastDonation = $_POST['lastDonation'];
    $location = $_POST['location'];
    $notes = $_POST['notes'];

    // Validate required fields
    if (empty($fullName) || empty($email) || empty($phone) || empty($blood_type) || empty($location)) {
        echo "Please fill in all required fields.";
        exit;
    }
$stet = "INSERT INTO donors (fullName, email, phone_no, blood_type, last_donation_date, donation_location, additionl_notes)
          VALUES ( '$fullName', '$email', '$phone', '$blood_type', '$lastDonation', '$location', '$notes')";

if (mysqli_query($connect, $stet)) {
    echo "<script>alert('Your form has been submitted');window.location='index.php';</script>";
} else {
    die("Error: " . mysqli_error($conn));
}

}?>
