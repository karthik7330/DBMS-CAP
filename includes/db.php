<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "hostelmate"
);

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

?>