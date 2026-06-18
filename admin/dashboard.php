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

/* Statistics */

$students = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM students"));

$rooms = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM rooms"));

$occupied = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM rooms
 WHERE occupied > 0"));

$available = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM rooms
 WHERE occupied < capacity"));

$payments = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM payments"));

$pending = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM payments
 WHERE status='Pending'"));

$complaints = mysqli_fetch_row(
mysqli_query($conn,
"SELECT COUNT(*) FROM complaints"));

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:95%;
    margin:auto;
}

h1{
    text-align:center;
}

.cards{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    flex:1;
    min-width:220px;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 8px gray;
    text-align:center;
}

.card h2{
    font-size:35px;
}

.menu{
    margin-bottom:20px;
    text-align:center;
}

.menu a{
    text-decoration:none;
    padding:10px 15px;
    background:#007bff;
    color:white;
    margin:5px;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h1>HostelMate Admin Dashboard</h1>

<div class="menu">

<a href="students.php">Students</a>

<a href="rooms.php">Rooms</a>

<a href="fees.php">Fees</a>

<a href="payment_status.php">Payments</a>

<a href="complaints.php">Complaints</a>

</div>

<div class="cards">

<div class="card">
<h3>Total Students</h3>
<h2><?php echo $students[0]; ?></h2>
</div>

<div class="card">
<h3>Total Rooms</h3>
<h2><?php echo $rooms[0]; ?></h2>
</div>

<div class="card">
<h3>Occupied Rooms</h3>
<h2><?php echo $occupied[0]; ?></h2>
</div>

<div class="card">
<h3>Available Rooms</h3>
<h2><?php echo $available[0]; ?></h2>
</div>

<div class="card">
<h3>Total Payments</h3>
<h2><?php echo $payments[0]; ?></h2>
</div>

<div class="card">
<h3>Pending Fees</h3>
<h2><?php echo $pending[0]; ?></h2>
</div>

<div class="card">
<h3>Total Complaints</h3>
<h2><?php echo $complaints[0]; ?></h2>
</div>

</div>

</div>

</body>
</html>