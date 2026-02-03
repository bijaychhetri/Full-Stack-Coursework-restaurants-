<?php
session_start();
if(isset($_SESSION['user_id'])){
    if ($_SESSION['user_type'] == "user") {
    }

    if($_SESSION['user_type'] == "admin"){
        header ("Loction: admin/admin_dashboard.php");
    }
}
else{
    header("Location: ../login.php");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="header">
    <a href="logout.php">Log Out</a>
    <a href="index.php">Home</a>
</div>

<div class="sidebar">
    <a href="user_dashboard.php">User Dashboard</a>
    <a href="view_orders.php">View Orders</a>

</div>

<div class="main">
    <p>This is User Dashboard</p>
</div>

</body> 
</html>