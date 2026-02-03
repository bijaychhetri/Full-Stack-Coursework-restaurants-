<?php
session_start();
include "db.php";

// Check if user is logged in
if(isset($_SESSION['user_id'])) {

    // Only normal users can place orders
    if($_SESSION['user_type'] == "user") {

        if(isset($_GET['menu_id'])) {

            // Use session user_id instead of GET
            $user_id = $_SESSION['user_id'];
            $item_id = $_GET['menu_id'];
            $status = "pending";

            // Insert order into database 
            $stmt = mysqli_prepare($conn, "INSERT INTO orders (`Customer id`, item_id, status) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iis", $user_id, $item_id, $status);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if(!$result){
                echo "Error!: " . $conn->error;
            } else {
                $message = "Order added successfully";
                header("Location: index.php?added_message=" . urlencode($message));
                exit;
            }

        }

    } elseif($_SESSION['user_type'] == "admin") {
        // Redirect admin to dashboard
        header("Location: admin/admin_dashboard.php");
        exit;
    }

} else {
    // Redirect not-logged-in users to login
    header("Location: login.php");
    exit();
}
?>
