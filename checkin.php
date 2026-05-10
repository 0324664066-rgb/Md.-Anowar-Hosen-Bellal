<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$date = date('Y-m-d H:i:s');

$query = "INSERT INTO attendance(user_id,checkin,status)
VALUES('$user_id','$date','Present')";

mysqli_query($conn,$query);

header("Location:dashboard.php");
?>
