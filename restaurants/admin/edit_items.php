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

if (isset($_POST['id']) && isset($_POST['name']) && isset($_POST['price']) && isset($_POST['category'])) {
    
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
   
    $stmt = mysqli_prepare($conn, "UPDATE menu_items SET name=?, price=?, category=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sdsi", $name, $price, $category, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "success";
    } else {
        echo "Database Error";
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo "Missing data";
}
?>
