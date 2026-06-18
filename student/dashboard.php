<?php

session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

include("../includes/db.php");

$student_id = $_SESSION['student_id'];

$query = mysqli_query($conn,

"SELECT s.*,
r.room_number,
r.room_type,
f.floor_name,
fi.name AS incharge_name,
fi.email AS incharge_email

FROM students s

LEFT JOIN rooms r
ON s.room_id = r.room_id

LEFT JOIN floors f
ON r.floor_id = f.floor_id

LEFT JOIN floor_incharge fi
ON f.floor_id = fi.floor_id

WHERE s.student_id='$student_id'");

$student = mysqli_fetch_assoc($query);

$paymentQuery = mysqli_query($conn,

"SELECT *
FROM payments
WHERE student_id='$student_id'
ORDER BY payment_id DESC
LIMIT 1");

$payment = mysqli_fetch_assoc($paymentQuery);

$pending = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM complaints
WHERE student_id='$student_id'
AND status='Pending'")
);

$progress = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM complaints
WHERE student_id='$student_id'
AND status='In Progress'")
);

$resolved = mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM complaints
WHERE student_id='$student_id'
AND status='Resolved'")
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
}

.card{
border-radius:15px;
box-shadow:0px 2px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="d-flex justify-content-between">

<h2>🏠 HostelMate Student Dashboard</h2>

<a href="../logout.php" class="btn btn-danger">
Logout
</a>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<div class="card p-3 mb-3">

<h4>Student Information</h4>

<p><b>Name:</b> <?php echo $student['name']; ?></p>

<p><b>Department:</b> <?php echo $student['department']; ?></p>

<p><b>Year:</b> <?php echo $student['year_study']; ?></p>

<p><b>Email:</b> <?php echo $student['email']; ?></p>

<p><b>Mobile:</b> <?php echo $student['mobile_number']; ?></p>

</div>

</div>

<div class="col-md-6">

<div class="card p-3 mb-3">

<h4>Room Information</h4>

<p><b>Room Number:</b>
<?php echo $student['room_number']; ?></p>

<p><b>Room Type:</b>
<?php echo $student['room_type']; ?></p>

<p><b>Floor:</b>
<?php echo $student['floor_name']; ?></p>

</div>

</div>

<div class="col-md-6">

<div class="card p-3 mb-3">

<h4>Fee Information</h4>

<p><b>Amount:</b>
₹<?php echo $payment['amount']; ?></p>

<p>

<b>Status:</b>

<?php

if($payment['status']=="Paid")
{
echo "<span class='badge bg-success'>Paid</span>";
}
else
{
echo "<span class='badge bg-danger'>Pending</span>";
}

?>

</p>

<p><b>Room Type:</b>
<?php echo $payment['room_type']; ?></p>

</div>

</div>

<div class="col-md-6">

<div class="card p-3 mb-3">

<h4>Complaint Summary</h4>

<p>
Pending :
<span class="badge bg-warning">
<?php echo $pending; ?>
</span>
</p>

<p>
In Progress :
<span class="badge bg-info">
<?php echo $progress; ?>
</span>
</p>

<p>
Resolved :
<span class="badge bg-success">
<?php echo $resolved; ?>
</span>
</p>

</div>

</div>

<div class="col-md-12">

<div class="card p-3">

<h4>Floor Incharge</h4>

<p><b>Name:</b>
<?php echo $student['incharge_name']; ?></p>

<p><b>Email:</b>
<?php echo $student['incharge_email']; ?></p>

</div>

</div>

<div class="col-md-12 mt-3">

<div class="card p-3">

<h4>Raise Complaint</h4>

<form action="raise_complaint.php" method="POST">

<textarea
name="description"
class="form-control"
placeholder="Enter Complaint Description"
required></textarea>

<br>

<button
type="submit"
name="submit"
class="btn btn-primary">

Submit Complaint

</button>

</form>

</div>

</div>

<div class="col-md-12 mt-3">

<div class="card p-3">

<h4>My Complaints</h4>

<table class="table table-bordered">

<tr>

<th>ID</th>

<th>Description</th>

<th>Status</th>

</tr>

<?php

$complaints = mysqli_query($conn,

"SELECT *
FROM complaints
WHERE student_id='$student_id'

ORDER BY complaint_id DESC");

while($row=mysqli_fetch_assoc($complaints))
{

?>

<tr>

<td>
<?php echo $row['complaint_id']; ?>
</td>

<td>
<?php echo $row['description']; ?>
</td>

<td>

<?php

if($row['status']=="Pending")
{
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['status']=="In Progress")
{
echo "<span class='badge bg-info'>In Progress</span>";
}
else
{
echo "<span class='badge bg-success'>Resolved</span>";
}

?>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</div>

</div>

</body>
</html>