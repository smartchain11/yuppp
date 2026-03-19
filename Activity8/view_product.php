<?php
require "db.php";

$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$_GET['id']]);
$product = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
<title>View Product</title>
<?php include "style.php"; ?>
</head>
<body>

<div class="container">
<h2>👁 View Product</h2>

<p><b>Product Name:</b> <?= htmlspecialchars($product['item_name']) ?></p>
<p><b>Category:</b> <?= htmlspecialchars($product['category']) ?></p>
<p><b>Price:</b> $<?= number_format($product['price'], 2) ?></p>
<p><b>Stock:</b> <?= htmlspecialchars($product['stock_quantity']) ?> units</p>

<a href="list_products.php" class="btn">Back to Inventory</a>
</div>

</body>
</html>