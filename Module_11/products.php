<?php
require_once './Module_9/config.php';
require_once './Module_9/DatabaseMySQLi.php';

$db = DatabaseMySQLi::getInstance();

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$params = [];
$where = "";

if (!empty($keyword)) {
    $where = "WHERE name LIKE ?";
    $params[] = "%$keyword%";
}

// Count
$countSql = "SELECT COUNT(*) FROM products $where";
$total = $db->query($countSql, $params)->fetch_row()[0];
$totalPages = ceil($total / $limit);

// Fetch
$sql = "SELECT * FROM products $where LIMIT $limit OFFSET $offset";
$result = $db->query($sql, $params);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h2>Products List</h2>

<form method="get">
    <input type="text" name="keyword" placeholder="Search product..."
           value="<?= htmlspecialchars($keyword); ?>">
    <button type="submit">Search</button>
</form>

<?php if ($result->num_rows > 0): ?>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= htmlspecialchars($row['price']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<div>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i; ?>&keyword=<?= urlencode($keyword); ?>">
            <?= ($i == $page) ? "<strong>$i</strong>" : $i; ?>
        </a>
    <?php endfor; ?>
</div>

<?php else: ?>
<p>No products found.</p>
<?php endif; ?>

</body>
</html>
