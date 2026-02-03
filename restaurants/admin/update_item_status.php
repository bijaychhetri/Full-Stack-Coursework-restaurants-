<?php
session_start();
include "../db.php";

// Check if user is logged in
if(isset($_SESSION['user_id'])) {

    // Allow only admin to update order status
    if ($_SESSION['user_type'] == "admin") {

        if(isset($_POST['submit'])) {
            $status = $_POST['status'];
            $order_id = $_POST['order_id'];

            // Update order status 
            $stmt = mysqli_prepare($conn, "UPDATE orders SET status=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "si", $status, $order_id);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if(!$result){
                echo "Error!: " . mysqli_error($conn);
            } else {
                // Redirect back to orders page after update
                header("Location: view_order_items.php");
                exit;
            }
        }

    } elseif($_SESSION['user_type'] == "user") {
        // Redirect normal users to their dashboard
        header("Location: ../user_dashboard.php");
        exit;
    }

} else {
    // Redirect not-logged-in users to login page
    header("Location: ../login.php");
    exit;
}
?>
