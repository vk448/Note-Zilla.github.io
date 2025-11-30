<?php

// maximum upload 200MB
ini_set('upload_max_filesize', '200M');
ini_set('post_max_size', '200M');

$targetDir = "uploads/";

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if (!empty($_FILES['file'])) {

    $fileName = time() . "_" . basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
        $fullURL = "https://yourdomain.com/uploads/" . $fileName;
        echo $fullURL;   // returns link like Catbox
    } else {
        echo "Error uploading file.";
    }

} else {
    echo "No file received.";
}

?>
