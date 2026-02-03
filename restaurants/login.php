<?php
include "db.php";

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        echo "Error!: {$conn->error}";
    } else {
        if ($result->num_rows > 0) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_type'] = $row['type'];
                if($_SESSION['user_id']){
                    if ($_SESSION['user_type'] == "admin") {
                        header("Location: admin/admin_dashboard.php");
                        }
                        if ($_SESSION['user_type'] == "user") {
                            header ("Location: index.php ");
                            }
                    }                
            } else {
                echo "<h1 >Password is wrong!</h1>";
            }
        } else {
            echo "<h1 Email not found!</h1>";
        }
    }
}
?>








<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resturant</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <form action="login.php" method="post"> 
        Enter your Email:<input type="email" name="email">
        Enter your password:<input type="password" name="password">
        <p>Resister now:<a href='register.php'>Register</a></p>
        <input type="submit" name="submit" value="log in">


    </form>

    
</body>
</html>