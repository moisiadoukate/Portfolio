<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); 
require_once '../db_params.php';




error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    die("Δεν έχετε άδεια για αυτή την ενέργεια.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $villa_id = $_POST['villa_id'];
    $caption = trim($_POST['caption']);
    $upload_dir = "uploads/"; 

if (!is_dir($upload_dir = "../uploads/")) {
    echo "⚠ Ο φάκελος `uploads/` δεν υπάρχει. Προσπάθεια δημιουργίας...<br>";

    if (!mkdir($upload_dir, 0777, true)) {
        die("❌ Αποτυχία δημιουργίας φακέλου `uploads/`. Δοκιμάστε να τον δημιουργήσετε χειροκίνητα.");
    } else {
        echo "✅ Ο φάκελος δημιουργήθηκε επιτυχώς!<br>";
    }
}


    $image = $_FILES['image'];
    $file_ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($file_ext, $allowed_ext)) {
        die("❌ Επιτρέπονται μόνο εικόνες τύπου: JPG, PNG, GIF, WEBP.");
    }

    if ($image['size'] > 500000) { 
        die("❌ Το αρχείο είναι πολύ μεγάλο. Μέγιστο μέγεθος: 500KB.");
    }

    $filename = uniqid() . "." . $file_ext;
    $target_path = $upload_dir . $filename;

    if (move_uploaded_file($image['tmp_name'], $target_path)) {
        if (!file_exists($target_path)) {
            die("❌ Το αρχείο δεν βρέθηκε μετά τη μεταφόρτωση.");
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO images (villa_id, filename, caption) VALUES (:villa_id, :filename, :caption)");
            $stmt->execute([
                'villa_id' => $villa_id,
                'filename' => $filename,
                'caption' => $caption
            ]);
            header("Location: villas.php?success=1"); 
            exit;
        } catch (PDOException $e) {
            echo "❌ Σφάλμα βάσης δεδομένων: " . $e->getMessage();
        }
    } else {
        die("❌ Η μεταφόρτωση απέτυχε! Δικαιώματα φακέλου: " . substr(sprintf('%o', fileperms($upload_dir)), -4));
    }
} else {
    die("❌ Μη έγκυρη αίτηση.");
}
?>
