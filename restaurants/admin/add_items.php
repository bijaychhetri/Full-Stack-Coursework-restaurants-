<?php
session_start();
include "../db.php";

if (isset($_SESSION['user_id'])) {

    if ($_SESSION['user_type'] == "admin") {

        if (isset($_POST['submit'])) {

            $image = basename($_FILES['image']['name']); 
            $temp_location = $_FILES['image']['tmp_name'];
            $tar_location = "../image/";

            $name = $_POST['name'];
            $price = $_POST['price'];
            $category = $_POST['category'];

            $stmt = mysqli_prepare($conn, "INSERT INTO menu_items (image, name, price, category) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $image, $name, $price, $category);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if (!$result) {
                $message = "Error!: {$conn->error}";
            } else {
                if(move_uploaded_file($temp_location, $tar_location . $image)){
                    $message = "Item added successfully!";
                } else {
                    $message = "Item added to DB, but image upload failed!";
                }
            }
        }
    }

    if ($_SESSION['user_type'] == "user") {
        header ("Loction: ../user_dashboard.php");
    }

} else {
    header("Location: ../login.php");
    exit();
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
<body>
    <div class="header">
    <a href="../logout.php">Log Out</a>
</div>

<div class="sidebar">
    <a href="admin_dashboard.php">Admin Dashboard</a>
    <a href="add_items.php">Add Menu Items</a>
    <a href="view_items.php">View Menu Items</a>
</div>

<div >
<form action="add_items.php" method="post" enctype="multipart/form-data">

    <?php if(isset($message)){ ?>
    <p ><?php echo $message; ?></p>
<?php } ?>

    Upload item Image:
    <input type="file" name="image"><br>

    Enter item Name:
    <input type="text" name="name"><br>

    Enter item Price:
    <input type="number" name="price"><br>

    Enter item Category:
    <input type="text" name="category"><br>

    <input type="submit" name="submit" value="add item">

</form>

    
</div>

</body>
</html>
