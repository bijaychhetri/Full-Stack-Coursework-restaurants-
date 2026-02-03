<?php
session_start();
include "db.php";


if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";


if (isset($_POST['submit'])) {

    // CSRF validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Invalid CSRF Token");
    }

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $type     = "user";
    $address  = trim($_POST['address']);
    $phone    = trim($_POST['phone']);

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p style='color:red;'>Invalid email format</p>";
    }
    // Phone validation (10 digits)
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "<p style='color:red;'>Phone must be 10 digits</p>";
    }
    // Password validation (6 chars + special char)
    elseif (!preg_match("/^(?=.*[!@#$%^&*]).{6,}$/", $password)) {
        $message = "<p style='color:red;'>Password must contain at least 6 characters and one special character</p>";
    }
    else {

        // Check if email exists
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email=?");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        $check = mysqli_stmt_get_result($check_stmt);
        if (mysqli_num_rows($check) > 0) {
            $message = "<p style='color:red;'>Email already exists</p>";
        }
        else {

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Use prepared statement
            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, type, address, phone) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $hashedPassword, $type, $address, $phone);
            
            if (mysqli_stmt_execute($stmt)) {
                $message = "<p style='color:green;'>Registered successfully</p>";
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // regenerate token
            } else {
                $message = "<p style='color:red;'>Database Error</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Register</h2>

<?php echo $message; ?>

<form action="register.php" method="post" id="registerForm">

    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

    Name:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" id="email" required>
    <span id="emailMsg"></span><br><br>

    Password:<br>
    <input type="password" name="password" required>
    <small>Min 6 chars + 1 special character</small><br><br>

    Address:<br>
    <textarea name="address" required></textarea><br><br>

    Phone:<br>
    <input type="text" name="phone" maxlength="10" required><br><br>

    <p>Go to login: <a href="login.php">Login</a></p>

    <input type="submit" name="submit" id="submitBtn" value="Sign Up">

</form>

<script>
document.getElementById("email").addEventListener("keyup", function () {

    let email = this.value;
    let msg = document.getElementById("emailMsg");
    let btn = document.getElementById("submitBtn");

    if (email.length === 0) {
        msg.innerHTML = "";
        btn.disabled = false;
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "check_email.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (this.responseText === "exists") {
            msg.innerHTML = "  Email already exists";
            msg.style.color = "red";
            btn.disabled = true;
        } else {
            msg.innerHTML = "  Email available";
            msg.style.color = "green";
            btn.disabled = false;
        }
    };

    xhr.send("email=" + encodeURIComponent(email));
});
</script>

</body>
</html>
