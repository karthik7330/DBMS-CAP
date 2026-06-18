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

$result = mysqli_query($conn,
"SELECT * FROM payments");

?>
<div style="margin-bottom:20px;">
<a href="dashboard.php">Dashboard</a> |
<a href="students.php">Students</a> |
<a href="rooms.php">Rooms</a> |
<a href="fees.php">Fees</a> |
<a href="payment_status.php">Payments</a> |
<a href="complaints.php">Complaints</a>
</div>
<h2>Payment Records</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Student ID</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['payment_id']; ?></td>

<td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['amount']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>
<a href="mark_paid.php?id=<?php echo $row['payment_id']; ?>">
Mark Paid
</a>
</td>

</tr>

<?php
}
?>

</table>