<?php
session_start(); if(!isset($_SESSION['username'])) header('Location: login.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload File</title>
    <style>
        body{font-family: Arial; background:#f0f4f8; padding:20px;}
        .container{max-width:500px;margin:auto;background:white;padding:20px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
        input, button{width:100%; padding:8px; margin:5px 0; box-sizing: border-box;}
        button{background:#007bff; color:white; border:none; border-radius:4px; cursor:pointer;}
        button:hover{background:#0056b3;}
        a{display:inline-block;margin-top:10px;}
    </style>
</head>
<body>
<div class="container">
    <h2>Upload File</h2>
    <form action="upload_handler.php" method="post" enctype="multipart/form-data">
        <input type="file" name="upload_file" required>
        <button type="submit">Upload</button>
    </form>
    <a href="index.php">Back to Dashboard</a>
</div>
</body>
</html>