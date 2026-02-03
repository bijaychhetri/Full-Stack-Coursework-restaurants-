<?php
session_start();
include "db.php";

$q = $_GET['q'] ?? "";

$stmt = $conn->prepare(
    "SELECT * FROM menu_items WHERE name LIKE ? OR category LIKE ?"
);
$like = "%" . $q . "%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>No food found</p>";
    exit;
}

while ($row = $result->fetch_assoc()) {
?>
<div class="product_card">
    <img src="image/<?= htmlspecialchars($row['image']) ?>" alt="Food">
    <h3><?= htmlspecialchars($row['name']) ?></h3>
    <p>Rs <?= htmlspecialchars($row['price']) ?></p>

    <?php if (isset($_SESSION['user_id'])) { ?>
        <a href="order_items.php?menu_id=<?= $row['id'] ?>">Buy</a>
    <?php } else { ?>
        <a href="login.php">Buy</a>
    <?php } ?>
</div>
<?php } ?>
