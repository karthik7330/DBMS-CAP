<?php

include("../includes/db.php");

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE payments
SET status='Paid'
WHERE payment_id='$id'");

header("Location: payment_status.php");
exit();

?>