<?php require "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Inventory</title>
<?php include "style.php"; ?>
</head>
<body>

<div class="container">
<h2>📦 Inventory List</h2>

<a href="create_product.php" class="btn">➕ Add Product</a>
<a href="index.php" class="btn" style="background:#555;">🏠 Home</a>

<table>
<tr>
<th>ID</th><th>Product Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th>
</tr>

<?php
$stmt = $pdo->query("SELECT * FROM products");
while ($row = $stmt->fetch()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>" . htmlspecialchars($row['item_name']) . "</td>
        <td>" . htmlspecialchars($row['category']) . "</td>
        <td>$" . number_format($row['price'], 2) . "</td>
        <td>{$row['stock_quantity']}</td>
        <td>
            <a class='btn' href='view_product.php?id={$row['id']}'>View</a>
            <a class='btn-edit' href='edit_product.php?id={$row['id']}'>Edit</a>
            <a class='btn-danger' href='delete_product.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>
</div>

</body>
</html>