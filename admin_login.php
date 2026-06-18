<?php
session_start();
include("includes/db.php");

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM admin
     WHERE username='$username'
     AND password='$password'");

    if(mysqli_num_rows($query)>0)
    {
        $_SESSION['admin']="admin";
        header("Location: admin/dashboard.php");
        exit();
    }
    else
    {
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
?>

<form method="POST">
<h2>Admin Login</h2>

<input type="text" name="username" placeholder="Username"><br><br>

<input type="password" name="password" placeholder="Password"><br><br>

<button name="login">Login</button>
</form>