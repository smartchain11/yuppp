<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$_GET['id']]);
    header("Location: list_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Product</title>
<?php include "style.php"; ?>
</head>
<body>

<div class="container">
<h2>❌ Delete Product?</h2>

<form method="POST">
<button class="btn-danger">Yes, Delete</button>
<a href="list_products.php" class="btn" style="background:#555;">Cancel</a>
</form>

</div>

</body>
</html>