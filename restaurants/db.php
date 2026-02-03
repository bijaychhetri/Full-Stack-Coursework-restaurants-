<?php
// $host = "localhost";
// $user = "root";
// $pass = "";          // default XAMPP password is empty
// $db   = "restaurant_db";

$host = "localhost";
$user = "np03cs4a240205";
$pass = "t56Oq8kZcJ";          // default XAMPP password is empty
$db   = "np03cs4a240205";


$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
