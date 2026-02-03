<?php
session_start();
include "../db.php";
include "../csrf.php";

if (!isset($_SESSION['user_id'])) {
    echo "Not logged in";
    exit;
}

if ($_SESSION['user_type'] !== "admin") {
    echo "Access denied";
    exit;
}


if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    echo "Invalid CSRF Token";
    exit;
}

if (isset($_POST['id'])) {
    
    $id = $_POST['id'];
    

    $stmt = mysqli_prepare($conn, "DELETE FROM menu_items WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "success";
    } else {
        echo "Database Error";
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo "Missing ID";
}
?>
