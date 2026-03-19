<?php
session_start(); if(!isset($_SESSION['username'])) exit('Not authorized');
$userNoteFilePath = __DIR__ . '/data/' . $_SESSION['username'] . '_notes.txt';
if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['note'])) file_put_contents($userNoteFilePath,$_POST['note']."\n",FILE_APPEND | LOCK_EX);
$savedNotesContent = file_exists($userNoteFilePath)? htmlspecialchars(file_get_contents($userNoteFilePath)) : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notes</title>
    <style>
        body{font-family: Arial; background:#f0f4f8; padding:20px;}
        .container{max-width:600px;margin:auto;background:white;padding:20px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
        textarea{width:100%; padding:8px; box-sizing: border-box;}
        button{padding:8px 12px; background:#007bff;color:white;border:none;border-radius:4px; cursor:pointer;}
        button:hover{background:#0056b3;}
        pre{background:#eee; padding:10px; border-radius:4px; max-height:300px; overflow:auto;}
        a{display:inline-block; margin-top:10px;}
    </style>
</head>
<body>
<div class="container">
    <h2>Notes for <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <form method="post">
        <textarea name="note" rows="5" placeholder="Write a note..."></textarea><br>
        <button type="submit">Add Note</button>
    </form>
    <h3>Saved Notes:</h3>
    <pre><?= $savedNotesContent ?></pre>
    <a href="index.php">Back to Dashboard</a>
</div>
</body>
</html>