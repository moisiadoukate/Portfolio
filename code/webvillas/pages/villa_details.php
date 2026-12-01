<?php
require_once '../db_params.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$villa_id = $_GET['villa_id'] ?? null;
if (!$villa_id || !is_numeric($villa_id)) {
    die("Σφάλμα: Μη έγκυρο ID βίλας.");
}

try {
    $stmt = $pdo->prepare("SELECT * FROM villas WHERE id = :villa_id");
    $stmt->execute(['villa_id' => $villa_id]);
    $villa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$villa) {
        die("Η βίλα δεν βρέθηκε.");
    }
} catch (PDOException $e) {
    die("Σφάλμα βάσης δεδομένων: " . htmlspecialchars($e->getMessage()));
}
?>

<h2><?php echo htmlspecialchars($villa['title'] ?? 'Άγνωστη Βίλα'); ?></h2>
<p><strong>Τοποθεσία:</strong> <?php echo htmlspecialchars($villa['location'] ?? 'Άγνωστη'); ?></p>
<p><strong>Χωρητικότητα:</strong> <?php echo htmlspecialchars($villa['guests'] ?? 'Μη διαθέσιμο'); ?> άτομα</p>
<p><strong>Τιμή ανά νύχτα:</strong> €<?php echo number_format($villa['price_per_night'] ?? 0, 2); ?></p>
<p><strong>Γεωγραφικό Πλάτος:</strong> <?php echo htmlspecialchars($villa['latitude'] ?? 'N/A'); ?></p>
<p><strong>Γεωγραφικό Μήκος:</strong> <?php echo htmlspecialchars($villa['longitude'] ?? 'N/A'); ?></p>
<p><strong>Ποιότητα:</strong> <?php echo htmlspecialchars($villa['rating'] ?? 'N/A'); ?> αστέρια</p>
<p><strong>Εξοπλισμός:</strong> <?php echo htmlspecialchars($villa['amenities'] ?? 'Δεν υπάρχουν πληροφορίες'); ?></p>
<p><strong>Περιγραφή:</strong> <?php echo nl2br(htmlspecialchars($villa['description'] ?? 'Δεν υπάρχει περιγραφή.')); ?></p>

<a href="search.php">⟵ Επιστροφή στην Αναζήτηση</a>