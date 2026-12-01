<?php
require_once '../db_params.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $activation_code = $_POST['activation_code'];

    try {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username AND activation_code = :activation_code AND is_active = 0");
        $stmt->execute(['username' => $username, 'activation_code' => $activation_code]);

        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("UPDATE users SET is_active = 1 WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $message = "Ο λογαριασμός σας ενεργοποιήθηκε με επιτυχία!";
        } else {
            $message = "Λάθος όνομα χρήστη ή κωδικός ενεργοποίησης.";
        }
    } catch (PDOException $e) {
        $message = "Σφάλμα κατά την ενεργοποίηση: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ενεργοποίηση Λογαριασμού</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Ενεργοποίηση Λογαριασμού</h1>
    <?php if ($message): ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="POST" action="activate.php">
        <label for="username">Όνομα Χρήστη:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="activation_code">Κωδικός Ενεργοποίησης:</label>
        <input type="text" id="activation_code" name="activation_code" required><br><br>
        <button type="submit">Ενεργοποίηση</button>
    </form>
</body>
</html>
