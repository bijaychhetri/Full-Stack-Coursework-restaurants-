<?php
session_start();
include "../db.php";
include "../csrf.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['user_type'] !== "admin") {
    header("Location: ../user_dashboard.php");
    exit;
}

$sql = "SELECT * FROM menu_items";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Database Error");
}

$csrf_token = get_csrf_token();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Menu Items</title>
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
    <a href="view_order_items.php">View Orders</a>
</div>

<div style="margin-left:220px; padding:20px;">
    <label>Search Items:</label>
    <input type="text" id="search">

    <table border="1" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="items-body">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr data-id="<?= $row['id']; ?>">
                <td><?= $row['id']; ?></td>
                <td><img src="../image/<?= $row['image']; ?>" width="60"></td>
                <td class="item-name"><?= $row['name']; ?></td>
                <td class="item-price"><?= $row['price']; ?></td>
                <td class="item-category"><?= $row['category']; ?></td>
                <td>
                    <button class="edit-btn">Edit</button>
                    <button class="delete-btn">Delete</button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
const CSRF_TOKEN = "<?= $csrf_token ?>";
</script>

<script src="script.js"></script>
</body>
</html>
