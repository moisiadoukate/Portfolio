<?php
require_once '../db_params.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$search = $_GET['search'] ?? '';

try {
    $stmt = $pdo->prepare("SELECT * FROM villas WHERE title LIKE :search OR location LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Σφάλμα βάσης δεδομένων: " . htmlspecialchars($e->getMessage()));
}
?>

<form method="GET" action="search.php">
    <input type="text" name="search" placeholder="Αναζήτηση τίτλου ή τοποθεσίας" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Αναζήτηση</button>
</form>

<?php if ($results): ?>
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <?php foreach ($results as $villa): ?>
            <div style="border: 1px solid #ccc; padding: 15px; width: 250px;">
                <h3><?php echo htmlspecialchars($villa['title']); ?></h3>
                <p><strong>Τοποθεσία:</strong> <?php echo htmlspecialchars($villa['location']); ?></p>
                <p><strong>Τιμή:</strong> €<?php echo number_format($villa['price_per_night'], 2); ?></p>
                <a href="villa_details.php?villa_id=<?php echo $villa['id']; ?>">Περισσότερες λεπτομέρειες</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p>Δεν βρέθηκαν αποτελέσματα.</p>
<?php endif; ?>