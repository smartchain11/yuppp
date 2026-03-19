<?php
require "db.php";

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$_GET['id']]);
$product = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE products SET item_name=?, category=?, price=?, stock_quantity=? WHERE id=?");
    $stmt->execute([$_POST['item_name'], $_POST['category'], $_POST['price'], $_POST['stock_quantity'], $_GET['id']]);
    header("Location: list_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<?php include "style.php"; ?>
</head>
<body>

<div class="container">
<h2>✏️ Edit Product</h2>

<form method="POST">
<input name="item_name" value="<?= htmlspecialchars($product['item_name']) ?>" required>
<input name="category" value="<?= htmlspecialchars($product['category']) ?>" required>
<input name="price" type="number" step="0.01" value="<?= htmlspecialchars($product['price']) ?>" required>
<input name="stock_quantity" type="number" value="<?= htmlspecialchars($product['stock_quantity']) ?>" required>
<button class="btn-edit">Update Product</button>
</form>

</div>

</body>
</html>