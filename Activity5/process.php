<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }


    function clean($data) {
        return htmlspecialchars(trim($data));
    }

    $name    = clean($_POST['name']);
    $email   = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = clean($_POST['subject']);
    $message = clean($_POST['message']);


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid Email Format");
    }


    $filePath = NULL;
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $allowed = ["jpg", "jpeg", "png", "pdf"];
        $fileName = $_FILES['file']['name'];
        $fileTmp  = $_FILES['file']['tmp_name'];
        $fileSize = $_FILES['file']['size'];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("File type not allowed. Please use JPG, PNG, or PDF.");
        }

        if ($fileSize > 5000000) { 
            die("File is too large.");
        }

        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newName = uniqid() . "." . $ext;
        if (move_uploaded_file($fileTmp, $uploadDir . $newName)) {
            $filePath = $uploadDir . $newName;
        }
    }

    
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message, file_attachment) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $subject, $message, $filePath);

    if ($stmt->execute()) {
        echo "<h1>Message Sent Successfully!</h1>";
        echo "<a href='index.php'>Go Back</a>";
    } else {
        echo "Error saving to database: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>