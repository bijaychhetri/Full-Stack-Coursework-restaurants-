<?php
session_start();
include "../db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$sql = "
SELECT 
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
";

$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>View Orders</title>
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
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['user_id'] ?></td>
    <td><?= htmlspecialchars($row['user_name']) ?></td>
    <td><?= htmlspecialchars($row['user_address']) ?></td>
    <td><?= htmlspecialchars($row['user_phone']) ?></td>
    <td><?= $row['item_id'] ?></td>
    <td><?= htmlspecialchars($row['item_name']) ?></td>
    <td>
        <img src="../image/<?= htmlspecialchars($row['item_image']) ?>" width="80">
    </td>
    <td><?= htmlspecialchars($row['item_category']) ?></td>
    <td><?= $row['item_price'] ?></td>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['order_status'] ?></td>
    <td>
        <form action="update_item_status.php" method="post">
            <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
            <select name="status">
                <option value="pending">pending</option>
                <option value="delivered">delivered</option>
            </select>
            <input type="submit" name="submit" value="Update">
        </form>
    </td>
</tr>
<?php } ?>
</tbody>
</table>

</body>
</html>
