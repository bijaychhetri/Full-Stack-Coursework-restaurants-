<?php
session_start();
if(isset($_SESSION['user_id'])){
    if ($_SESSION['user_type'] == "admin") {
    }

    if($_SESSION['user_type'] == "user"){
        header("Location: ../user_dashboard.php");
exit();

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
    <link rel="stylesheet" href="../style.css">

</head>
<body  class="dashboard">
<div class="header">
    <a href="../logout.php">Log Out</a>
</div>


<div class="sidebar">
    <a href="admin_dashboard.php">Admin Dashboard</a>
    <a href="add_items.php">Add Menu Items</a>
    <a href="view_items.php">View Menu Items</a>
    <a href="view_order_items.php">View Orders</a>
</div>

<div class="main">
    <p>This is admin dashboard</p>
</div>

</body>
</html>