<?php
session_start();
if (!isset($_SESSION['username'])) exit('Not authorized');

$uploadDirectory = __DIR__ . '/uploads/';
$uploadedFile = $_FILES['upload_file'] ?? null;

if ($uploadedFile) {
    $permittedFileTypes = ['image/png','image/jpeg','text/plain','application/pdf'];
    if (!in_array($uploadedFile['type'], $permittedFileTypes)) exit('File type not allowed.');

    $newFileName = uniqid() . "_" . basename($uploadedFile['name']);
    $destinationPath = $uploadDirectory . $newFileName;

    if (move_uploaded_file($uploadedFile['tmp_name'], $destinationPath)) {
        // Log metadata
        $metadataLogFile = __DIR__.'/data/log.json';
        $uploadLog = json_decode(file_get_contents($metadataLogFile) ?: '[]', true);
        $uploadLog[] = [
            'original_name'=>$uploadedFile['name'],
            'server_name'=>$newFileName,
            'uploader'=>$_SESSION['username'],
            'timestamp'=>date('c')
        ];
        file_put_contents($metadataLogFile, json_encode($uploadLog, JSON_PRETTY_PRINT), LOCK_EX);

        echo "Upload successful! <a href='download.php?file=$newFileName'>Download</a>";
    } else {
        echo "Error uploading file.";
    }
}