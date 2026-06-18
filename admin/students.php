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

$result = mysqli_query($conn,"SELECT * FROM students");
?>
<div style="margin-bottom:20px;">
<a href="dashboard.php">Dashboard</a> |
<a href="students.php">Students</a> |
<a href="rooms.php">Rooms</a> |
<a href="fees.php">Fees</a> |
<a href="payment_status.php">Payments</a> |
<a href="complaints.php">Complaints</a>
</div>
<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Department</th>
<th>Room</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['department']; ?></td>

<td><?php echo $row['room_id']; ?></td>

<td>
<a href="allocate_room.php?student_id=<?php echo $row['student_id']; ?>">
Allocate Room
</a>
</td>

</tr>

<?php
}
?>

</table>