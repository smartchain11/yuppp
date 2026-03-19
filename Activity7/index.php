<?php
session_start();
if(!isset($_SESSION['username'])) header('Location: login.php');
if(isset($_POST['items_per_page'])) setcookie('items_per_page',$_POST['items_per_page'],time()+3600*24*30,"","",false,true);
$userItemsPerPage = $_COOKIE['items_per_page'] ?? 10;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body{font-family: Arial; background:#f0f4f8; padding:20px;}
        .container{max-width:600px;margin:auto;background:white;padding:20px;border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        select{padding:6px;}
        button{padding:6px 12px; background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer;}
        button:hover{background:#0056b3;}
        a{margin-right:10px;}
    </style>
</head>
<body>
<div class="container">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h1>
    <form method="post">
        Items per page:
        <select name="items_per_page">
            <option <?= $userItemsPerPage==10?'selected':'' ?>>10</option>
            <option <?= $userItemsPerPage==20?'selected':'' ?>>20</option>
            <option <?= $userItemsPerPage==50?'selected':'' ?>>50</option>
        </select>
        <button type="submit">Set</button>
    </form>
    <p>
        <a href="upload_form.php">Upload File</a>
        <a href="notes.php">Notes</a>
        <a href="logout.php">Logout</a>
    </p>
</div>
</body>
</html>