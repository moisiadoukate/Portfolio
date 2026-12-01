<?php
session_start();
require_once '../db_params.php';

if (!isset($_SESSION['user_id'])) {
    die("Δεν έχετε άδεια για αυτή την ενέργεια.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['image_id'])) {
    $stmt = $pdo->prepare("SELECT filename FROM villa_images WHERE id = :id");
    $stmt->execute(['id' => $_POST['image_id']]);
    $image = $stmt->fetch();

    if ($image) {
        unlink("uploads/" . $image['filename']);
        $stmt = $pdo->prepare("DELETE FROM villa_images WHERE id = :id");
        $stmt->execute(['id' => $_POST['image_id']]);
        echo "Η εικόνα διαγράφηκε!";
    } else {
        echo "Η εικόνα δεν βρέθηκε.";
    }
}
?>
