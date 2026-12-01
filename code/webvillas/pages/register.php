<?php
require_once '../db_params.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    if (strlen($password) < 10) {
        $message = "Το password πρέπει να έχει τουλάχιστον 10 χαρακτήρες.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $stmt->execute(['username' => $username, 'email' => $email]);
            if ($stmt->rowCount() > 0) {
                $message = "Το username ή το email χρησιμοποιούνται ήδη.";
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                $activation_code = rand(10000, 99999);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, activation_code) VALUES (:username, :email, :password_hash, :activation_code)");
                $stmt->execute([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => $password_hash,
                    'activation_code' => $activation_code
                ]);
                $message = "Η εγγραφή ολοκληρώθηκε! Ο κωδικός ενεργοποίησης είναι: $activation_code";
            }
        } catch (PDOException $e) {
            $message = "Σφάλμα κατά την εγγραφή: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή Χρήστη</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Εγγραφή Χρήστη</h1>
    <?php if ($message): ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="POST" action="register.php">
        <label for="username">Όνομα Χρήστη:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit">Εγγραφή</button>
    </form>
</body>
</html>
