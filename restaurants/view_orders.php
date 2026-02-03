<?php
session_start();
include "db.php";

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Redirect admin users to admin dashboard
if ($_SESSION['user_type'] === "admin") {
    header("Location: admin/admin_dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Select orders for the logged-in user 
$stmt = mysqli_prepare($conn, "SELECT 
            users.id AS user_id,
            users.name AS user_name,
            users.address AS user_address,
            users.phone AS user_phone,
            menu_items.id AS item_id,
            menu_items.name AS item_name,
            menu_items.image AS item_image,
            menu_items.category AS item_category,
            menu_items.price AS item_price,
            orders.id AS order_id,
            orders.status AS order_status
        FROM orders
        JOIN users ON orders.`Customer id` = users.id
        JOIN menu_items ON orders.item_id = menu_items.id
        WHERE orders.`Customer id` = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <a href="user_dashboard.php">Back</a> | 
    <a href="logout.php">Logout</a>
</div>

<table border="1">
    <thead>
        <tr>
            <th>Customer ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Item ID</th>
            <th>Item Name</th>
            <th>Image</th>
            <th>Category</th>
            <th>Price</th>
            <th>Order ID</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['user_id']); ?></td>
            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
            <td><?php echo htmlspecialchars($row['user_address']); ?></td>
            <td><?php echo htmlspecialchars($row['user_phone']); ?></td>
            <td><?php echo htmlspecialchars($row['item_id']); ?></td>
            <td><?php echo htmlspecialchars($row['item_name']); ?></td>
            <td>
                <img src="image/<?php echo htmlspecialchars($row['item_image']); ?>" width="80">
            </td>
            <td><?php echo htmlspecialchars($row['item_category']); ?></td>
            <td><?php echo htmlspecialchars($row['item_price']); ?></td>
            <td><?php echo htmlspecialchars($row['order_id']); ?></td>
            <td><?php echo htmlspecialchars($row['order_status']); ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
