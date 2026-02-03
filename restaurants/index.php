<?php
session_start();
include "db.php";

$search = $_GET['search'] ?? "";

$stmt = $conn->prepare(
    "SELECT * FROM menu_items WHERE name LIKE ? OR category LIKE ?"
);
$like = "%" . $search . "%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <ul>
        <?php if (!isset($_SESSION['user_id'])) { ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php } else { ?>
            <li><a href="user_dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php } ?>
    </ul>
</nav>

<header>
    <h1>Order Your Favourite Food</h1>


    <form id="searchForm" method="get">
        <input
            type="text"
            id="search"
            name="search"
            placeholder="Search food or category"
            value="<?= htmlspecialchars($search) ?>"
            autocomplete="off"
        >
        <button type="submit">Search</button>
    </form>
</header>

<!-- FOOD ITEMS -->
<section id="menu">
<?php
if ($result->num_rows === 0) {
    echo "<p>No food found</p>";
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
</section>


<script>
const searchInput = document.getElementById("search");
const menu = document.getElementById("menu");
const form = document.getElementById("searchForm");

function fetchItems() {
    fetch("search_menu.php?q=" + encodeURIComponent(searchInput.value))
        .then(res => res.text())
        .then(data => {
            menu.innerHTML = data;
        });
}


searchInput.addEventListener("keyup", fetchItems);


form.addEventListener("submit", function (e) {
    e.preventDefault();
    fetchItems();
});
</script>

</body>
</html>
