<?php

include("../includes/db.php");

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE complaints
SET status='Resolved'
WHERE complaint_id='$id'
");

header("Location: complaints.php");
exit();

?>