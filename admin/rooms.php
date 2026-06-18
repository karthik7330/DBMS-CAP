<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../admin_login.php");
    exit();
}

include("../includes/db.php");
?>
<?php
include("../includes/db.php");

$result = mysqli_query($conn,"SELECT * FROM rooms");
?>

<!DOCTYPE html>
<html>
<head>
<title>Rooms</title>
</head>

<body>
<div style="margin-bottom:20px;">
<a href="dashboard.php">Dashboard</a> |
<a href="students.php">Students</a> |
<a href="rooms.php">Rooms</a> |
<a href="fees.php">Fees</a> |
<a href="payment_status.php">Payments</a> |
<a href="complaints.php">Complaints</a>
</div>
<h2>Room Management</h2>

<table border="1" cellpadding="10">

<tr>
<th>Room ID</th>
<th>Room Number</th>
<th>Capacity</th>
<th>Occupied</th>
<th>Status</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
<td><?php echo $row['room_id']; ?></td>
<td><?php echo $row['room_number']; ?></td>
<td><?php echo $row['capacity']; ?></td>
<td><?php echo $row['occupied']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>