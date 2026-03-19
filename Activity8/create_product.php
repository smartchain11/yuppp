<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO products (item_name, category, price, stock_quantity) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['item_name'], $_POST['category'], $_POST['price'], $_POST['stock_quantity']]);
    header("Location: list_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<?php include "style.php"; ?>
</head>
<body>

<div class="container">
<h2>➕ Add Product</h2>

<form method="POST">
<input name="item_name" placeholder="Product Name" required>
<input name="category" placeholder="Category" required>
<input name="price" type="number" step="0.01" placeholder="Price" required>
<input name="stock_quantity" type="number" placeholder="Stock Quantity" required>
<button class="btn">Save Product</button>
</form>

</div>

</body>
</html>