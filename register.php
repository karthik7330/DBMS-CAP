<?php

include("includes/db.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $dept = $_POST['department'];
    $year = $_POST['year'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $mobile = $_POST['mobile'];
    $parent_name = $_POST['parent_name'];
    $parent_mobile = $_POST['parent_mobile'];
    $room_type = $_POST['room_type'];

    /* Find Available Room */

    $roomQuery = mysqli_query($conn,

    "SELECT *
     FROM rooms
     WHERE room_type='$room_type'
     AND occupied < capacity
     LIMIT 1");

    if(mysqli_num_rows($roomQuery)==0)
    {
        echo "<script>alert('No Available Rooms For Selected Room Type');</script>";
    }
    else
    {
        $room = mysqli_fetch_assoc($roomQuery);

        $room_id = $room['room_id'];

        /* Get Fee Amount */

        $feeQuery = mysqli_query($conn,

        "SELECT fee_amount
         FROM room_fees
         WHERE room_type='$room_type'");

        $feeData = mysqli_fetch_assoc($feeQuery);

        $fee = $feeData['fee_amount'];

        /* Insert Student */

        $query = "

        INSERT INTO students
        (
        name,
        department,
        year_study,
        email,
        password,
        mobile_number,
        parent_name,
        parent_mobile,
        room_type_preference,
        room_id
        )

        VALUES
        (
        '$name',
        '$dept',
        '$year',
        '$email',
        '$password',
        '$mobile',
        '$parent_name',
        '$parent_mobile',
        '$room_type',
        '$room_id'
        )
        ";

        if(mysqli_query($conn,$query))
        {
            $student_id = mysqli_insert_id($conn);

            /* Update Room Occupancy */

            mysqli_query($conn,

            "UPDATE rooms
             SET occupied = occupied + 1
             WHERE room_id='$room_id'");

            /* Generate Fee Record */

            mysqli_query($conn,

            "INSERT INTO payments
            (
            student_id,
            amount,
            payment_date,
            status,
            room_type
            )

            VALUES
            (
            '$student_id',
            '$fee',
            CURDATE(),
            'Pending',
            '$room_type'
            )");

            echo "<script>alert('Registration Successful. Room Allocated and Fee Generated');</script>";
        }
        else
        {
            echo "<script>alert('Registration Failed');</script>";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>HostelMate Registration</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
}

.container{
    width:500px;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

h2{
    text-align:center;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:10px;
}

button{
    width:100%;
    padding:12px;
    background:#28a745;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#218838;
}

</style>

</head>

<body>

<div class="container">

<h2>HostelMate Student Registration</h2>

<form method="POST">

<input type="text"
name="name"
placeholder="Student Name"
required>

<input type="text"
name="department"
placeholder="Department"
required>

<input type="number"
name="year"
placeholder="Year of Study"
required>

<input type="email"
name="email"
placeholder="Email Address"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<input type="text"
name="mobile"
placeholder="Mobile Number"
required>

<input type="text"
name="parent_name"
placeholder="Parent Name"
required>

<input type="text"
name="parent_mobile"
placeholder="Parent Mobile Number"
required>

<select name="room_type" required>

<option value="">
Select Room Type
</option>

<?php

$fees = mysqli_query($conn,
"SELECT * FROM room_fees");

while($row=mysqli_fetch_assoc($fees))
{
?>

<option value="<?php echo $row['room_type']; ?>">

<?php echo $row['room_type']; ?>

(₹<?php echo $row['fee_amount']; ?>)

</option>

<?php
}
?>

</select>

<button type="submit"
name="register">

Register

</button>

</form>

</div>

</body>
</html>
