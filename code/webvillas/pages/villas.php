<?php
session_start();
require_once '../db_params.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $location = $_POST['location'];
    $guests = $_POST['guests'];
    $price_per_night = $_POST['price_per_night'];
    $description = $_POST['description'];

    try {
        $stmt = $pdo->prepare("INSERT INTO villas (user_id, title, location, guests, price_per_night, description) VALUES (:user_id, :title, :location, :guests, :price_per_night, :description)");
        $stmt->execute([
            'user_id' => $_SESSION['user_id'],
            'title' => $title,
            'location' => $location,
            'guests' => $guests,
            'price_per_night' => $price_per_night,
            'description' => $description,
        ]);
        $message = "Η βίλα προστέθηκε με επιτυχία!";
    } catch (PDOException $e) {
        $message = "Σφάλμα: " . $e->getMessage();
    }
}

$villas = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM villas WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $villas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Σφάλμα: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Οι Βίλες Μου</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Οι Βίλες Μου</h1>
    <?php if ($message): ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php endif; ?>

    <h2>Προσθήκη Νέας Βίλας</h2>
    <form method="POST" action="villas.php">
        <label for="title">Τίτλος:</label>
        <input type="text" id="title" name="title" required><br><br>
        <label for="location">Τοποθεσία:</label>
        <input type="text" id="location" name="location" required><br><br>
        <label for="guests">Χωρητικότητα (άτομα):</label>
        <input type="number" id="guests" name="guests" required><br><br>
        <label for="price_per_night">Τιμή ανά νύχτα (€):</label>
        <input type="number" step="100" id="price_per_night" name="price_per_night" required><br><br>
        <label>Γεωγραφικό Πλάτος:</label>
        <input type="text" name="latitude" required><br><br>
        <label>Γεωγραφικό Μήκος:</label>
        <input type="text" name="longitude" required><br><br>
        <label>Ποιότητα (1-5 αστέρια):</label>
        <div class="star-rating">
            <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
            <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
            <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
            <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
            <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
        </div><br><br>
        <label>Εξοπλισμός (επιλέξτε όσα ισχύουν):</label>
        <div>
            <input type="checkbox" name="amenities[]" value="Πισίνα"> Πισίνα
            <input type="checkbox" name="amenities[]" value="Γυμναστήριο"> Γυμναστήριο
            <input type="checkbox" name="amenities[]" value="Πάρκινγκ"> Πάρκινγκ
            <input type="checkbox" name="amenities[]" value="Σάουνα"> Σάουνα
        </div><br><br>
        <label for="description">Περιγραφή:</label>
        <textarea id="description" name="description" rows="5" required></textarea><br><br>
        <button type="submit">Προσθήκη</button>
    </form>

    <h2>Η Λίστα των Βιλών</h2>
<?php if (count($villas) > 0): ?>
    <ul>
        <?php foreach ($villas as $villa): ?>
            <li>
                <strong><?php echo htmlspecialchars($villa['title']); ?></strong><br>
                Τοποθεσία: <?php echo htmlspecialchars($villa['location']); ?><br>
                Χωρητικότητα (άτομα): <?php echo $villa['guests']; ?><br>
                Τιμή ανά νύχτα: €<?php echo number_format($villa['price_per_night'], 2); ?><br>
                Γεωγραφικό Πλάτος: <?php echo $villa['latitude']; ?><br>
                Γεωγραφικό Μήκος: <?php echo $villa['longitude']; ?><br>
                Ποιότητα: <?php echo $villa['rating']; ?> αστέρια
                <div class="star-display">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star <?php echo $i <= $villa['rating'] ? 'filled' : ''; ?>">★</span>
                    <?php endfor; ?>
                </div><br>
                Εξοπλισμός: <?php echo htmlspecialchars($villa['amenities']); ?><br>
                Περιγραφή: <?php echo nl2br(htmlspecialchars($villa['description'])); ?><br>
                <br>
                <form method="GET" action="edit_villa.php">
                    <input type="hidden" name="villa_id" value="<?php echo $villa['id']; ?>">
                    <button type="submit">Επεξεργασία</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Δεν έχετε προσθέσει καμία βίλα ακόμα.</p>
<?php endif; ?>

    <h2>Μεταφόρτωση Εικόνων για τη Βίλα</h2>
<form action="upload.php" method="POST" enctype="multipart/form-data">
    <label for="villa_id">Επιλέξτε Βίλα:</label>
    <select name="villa_id" required>
        <?php
        $stmt = $pdo->prepare("SELECT id, title FROM villas WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $_SESSION['user_id']]);
        while ($villa = $stmt->fetch()) {
            echo "<option value='{$villa['id']}'>{$villa['title']}</option>";
        }
        ?>
    </select>
    <br><br>

    <label for="image">Εικόνα (Μόνο JPG, έως 500KB):</label>
    <input type="file" name="image" accept="image/jpeg" required>
    <br><br>

    <label for="caption">Λεζάντα:</label>
    <input type="text" name="caption" required>
    <br><br>

    <button type="submit">Ανέβασμα</button>
</form>
<h2>Εικόνες των Βιλών</h2>
<?php
$stmt = $pdo->prepare("SELECT * FROM villa_images WHERE villa_id IN (SELECT id FROM villas WHERE user_id = :user_id)");
$stmt->execute(['user_id' => $_SESSION['user_id']]);
$images = $stmt->fetchAll();

if ($images) {
    foreach ($images as $image) {
        echo "<div>
                <img src='uploads/{$image['filename']}' alt='{$image['caption']}' width='200'>
                <p>{$image['caption']}</p>
                <form action='delete_image.php' method='POST'>
                    <input type='hidden' name='image_id' value='{$image['id']}'>
                    <button type='submit'>Διαγραφή</button>
                </form>
            </div>";
    }
} else {
    echo "<p>Δεν υπάρχουν εικόνες ακόμα.</p>";
}
?>



</body>
</html>
