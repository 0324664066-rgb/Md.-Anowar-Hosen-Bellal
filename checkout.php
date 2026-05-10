<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$date = date('Y-m-d H:i:s');

$query = "UPDATE attendance
SET checkout='$date'
WHERE user_id='$user_id'
AND checkout IS NULL
ORDER BY id DESC
LIMIT 1";

mysqli_query($conn,$query);

header("Location:dashboard.php");
?>
