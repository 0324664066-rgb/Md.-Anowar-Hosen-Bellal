<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location:index.php");
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['name']; ?></h2>

<a href="checkin.php">
    <button>Check In</button>
</a>

<a href="checkout.php">
    <button>Check Out</button>
</a>

<a href="logout.php">
    <button>Logout</button>
</a>

<h3>Attendance History</h3>

<table>
<tr>
    <th>Date</th>
    <th>Check In</th>
    <th>Check Out</th>
    <th>Status</th>
</tr>

<?php
$query = "SELECT * FROM attendance WHERE user_id='$user_id' ORDER BY id DESC";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?php echo date('Y-m-d',strtotime($row['checkin'])); ?></td>
    <td><?php echo $row['checkin']; ?></td>
    <td><?php echo $row['checkout']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
