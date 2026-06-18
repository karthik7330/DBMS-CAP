<?php

include("../includes/db.php");

$student_id = $_GET['student_id'];

$roomQuery = mysqli_query($conn,
"SELECT * FROM rooms
 WHERE occupied < capacity
 LIMIT 1");

if(mysqli_num_rows($roomQuery)>0)
{
    $room = mysqli_fetch_assoc($roomQuery);

    $room_id = $room['room_id'];

    mysqli_query($conn,
    "UPDATE students
     SET room_id='$room_id'
     WHERE student_id='$student_id'");

    mysqli_query($conn,
    "UPDATE rooms
     SET occupied=occupied+1
     WHERE room_id='$room_id'");

    echo "Room Allocated Successfully";
}
else
{
    echo "No Rooms Available";
}

?>