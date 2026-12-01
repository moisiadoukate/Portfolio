<?php
if (!isset($villa_id)) {
    exit();
}

$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$file_name = basename($_FILES["image"]["name"]);
$target_file = $target_dir . uniqid() . "_" . $file_name;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
$allowed_types = ['jpg', 'jpeg', 'png'];

if (in_array($imageFileType, $allowed_types) && $_FILES["image"]["size"] <= 2000000) {
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO villa_images (villa_id, image_path) VALUES (?, ?)");
        $stmt->execute([$villa_id, $target_file]);
    }
}
?>
