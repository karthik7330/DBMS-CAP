<?php

session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['submit']))
{
    $student_id = $_SESSION['student_id'];
    $description = $_POST['description'];

    $query = "INSERT INTO complaints
              (student_id,description,status)
              VALUES
              ('$student_id','$description','Pending')";

    mysqli_query($conn,$query);

    echo "<script>alert('Complaint Submitted Successfully');</script>";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Raise Complaint</title>
</head>

<body>

<h2>Maintenance Complaint</h2>

<form method="POST">

<textarea
name="description"
rows="5"
cols="50"
placeholder="Enter Complaint Details"
required>
</textarea>

<br><br>

<button type="submit"
name="submit">
Submit Complaint
</button>

</form>

<br>

<a href="dashboard.php">
Back to Dashboard
</a>

</body>
</html>