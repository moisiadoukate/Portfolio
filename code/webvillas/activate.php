<?php
include 'db.php'; // Σύνδεση με τη βάση δεδομένων

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $activation_code = trim($_POST["activation_code"]);

    // Έλεγχος αν υπάρχει ο χρήστης με αυτόν τον κωδικό ενεργοποίησης
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username AND activation_code = :activation_code AND is_active = 0");
    $stmt->execute([':username' => $username, ':activation_code' => $activation_code]);
    $user = $stmt->fetch();

    if ($user) {
        // Ενεργοποίηση του λογαριασμού
        $update_stmt = $pdo->prepare("UPDATE users SET is_active = 1 WHERE id = :id");
        $update_stmt->execute([':id' => $user['id']]);
        $message = "Ο λογαριασμός σας ενεργοποιήθηκε! Μπορείτε να συνδεθείτε.";
    } else {
        $message = "Λάθος username ή κωδικός ενεργοποίησης!";
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
<link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Ενεργοποίηση Λογαριασμού</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; margin: auto; }
        input, button { width: 100%; padding: 10px; margin-top: 5px; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<h2>Ενεργοποίηση Λογαριασμού</h2>

<form method="POST" action="activate.php">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>

    <label for="activation_code">Κωδικός Ενεργοποίησης:</label>
    <input type="text" id="activation_code" name="activation_code" required>

    <button type="submit">Ενεργοποίηση</button>
</form>

<p class="<?php echo (strpos($message, 'Λάθος') !== false) ? 'error' : 'success'; ?>">
    <?php echo $message; ?>
</p>
<a href="index.php">Επιστροφή</a>
<a href="login.php">Σύνδεση</a>
</body>
</html>

