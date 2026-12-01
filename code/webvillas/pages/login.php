<?php
session_start();
require_once '../db_params.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE username = :username AND is_active = 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Λάθος όνομα χρήστη ή κωδικός πρόσβασης.";
        }
    } catch (PDOException $e) {
        $message = "Σφάλμα κατά την είσοδο: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση Χρήστη</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Σύνδεση Χρήστη</h1>
    <?php if ($message): ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php endif; ?>
    <form method="POST" action="login.php">
        <label for="username">Όνομα Χρήστη:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Κωδικός Πρόσβασης:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit">Σύνδεση</button>
    </form>
</body>
</html>
