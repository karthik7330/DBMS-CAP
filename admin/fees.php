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

if(isset($_POST['addfee']))
{
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];

    $query = "INSERT INTO payments
              (student_id,amount,payment_date,status)
              VALUES
              ('$student_id','$amount',CURDATE(),'Pending')";

    mysqli_query($conn,$query);

    echo "Fee Record Added";
}
?>
<div style="margin-bottom:20px;">
<a href="dashboard.php">Dashboard</a> |
<a href="students.php">Students</a> |
<a href="rooms.php">Rooms</a> |
<a href="fees.php">Fees</a> |
<a href="payment_status.php">Payments</a> |
<a href="complaints.php">Complaints</a>
</div>
<h2>Add Hostel Fee</h2>

<form method="POST">

Student ID:
<input type="number"
name="student_id"
required>

<br><br>

Fee Amount:
<input type="number"
name="amount"
required>

<br><br>

<button name="addfee">
Add Fee
</button>

</form>