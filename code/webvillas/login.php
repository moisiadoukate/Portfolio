<?php
session_start();
include 'db.php'; // Σύνδεση με τη βάση δεδομένων

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Έλεγχος αν υπάρχει ο χρήστης και είναι ενεργοποιημένος
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = :username AND is_active = 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user && hash('sha512', $password . "s@lt") === $user['password']) {
        // Δημιουργία session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        header("Location: dashboard.php"); // Μεταφορά στο dashboard
        exit();
    } else {
        $message = "Λάθος username ή password ή ο λογαριασμός δεν είναι ενεργοποιημένος!";
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
<link id="theme-stylesheet" rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Σύνδεση</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; margin: auto; }
        input, button { width: 100%; padding: 10px; margin-top: 5px; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>Σύνδεση</h2>

<form method="POST" action="login.php">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>

    <label for="password">Κωδικός:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Σύνδεση</button>
</form>

<p class="error"><?php echo $message; ?></p>
<a href="index.php">Επιστροφή</a>
<a href="register.php">Εγγραφή</a>
</body>
</html>