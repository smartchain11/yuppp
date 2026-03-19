<?php
session_start();
if (!isset($_SESSION['username'])) exit('Not authorized');

$requestedFileName = $_GET['file'] ?? '';
$absoluteFilePath = __DIR__ . '/uploads/' . basename($requestedFileName);

if (file_exists($absoluteFilePath)) {
    header('Content-Disposition: attachment; filename="'.basename($absoluteFilePath).'"');
    header('Content-Type: application/octet-stream');
    readfile($absoluteFilePath);
    exit;
} else {
    echo "File not found.";
}