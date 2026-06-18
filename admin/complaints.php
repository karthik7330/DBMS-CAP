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

$result = mysqli_query($conn,"
SELECT c.*, s.name
FROM complaints c
JOIN students s
ON c.student_id = s.student_id
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Complaints</title>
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
<h2>Complaint Management</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Student</th>
<th>Description</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['complaint_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>
<a href="resolve_complaint.php?id=<?php echo $row['complaint_id']; ?>">
Resolve
</a>
</td>

</tr>

<?php
}
?>

</table>

</body>
</html>