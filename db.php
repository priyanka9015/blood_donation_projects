<?php
$connect=mysqli_connect("localhost","root","","blood_donate","3307");

if(!$connect){
    die(mysql_error($connect));
}
?>
