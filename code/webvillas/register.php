<?php
include 'db.php'; // Σύνδεση με τη βάση δεδομένων

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Έλεγχος αν το password και το confirm_password είναι ίδια
    if ($password !== $confirm_password) {
        $message = "Τα passwords δεν ταιριάζουν!";
    } elseif (strlen($password) < 10 || !preg_match("/^[a-zA-Z0-9!@_-]+$/", $password)) {
        $message = "Ο κωδικός πρέπει να έχει τουλάχιστον 10 χαρακτήρες και να περιέχει μόνο επιτρεπτούς χαρακτήρες.";
    } else {
        // Έλεγχος αν υπάρχει ήδη το username ή το email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
        $stmt->execute([':username' => $username, ':email' => $email]);
        if ($stmt->fetch()) {
            $message = "Το username ή το email χρησιμοποιείται ήδη!";
        } else {
            // Κρυπτογράφηση του password
            $hashed_password = hash('sha512', $password . "s@lt");
            $activation_code = rand(10000, 99999);

            // Εισαγωγή στη βάση
            $sql = "INSERT INTO users (username, email, password, activation_code, is_active) 
                    VALUES (:username, :email, :password, :activation_code, 0)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashed_password,
                ':activation_code' => $activation_code
            ]);

            // Εμφάνιση επιτυχίας
            $message = "Η εγγραφή ολοκληρώθηκε! Ο κωδικός ενεργοποίησης σας είναι: " . $activation_code;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
<link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Εγγραφή Χρήστη</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; margin: auto; }
        input, button { width: 100%; padding: 10px; margin-top: 5px; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>Εγγραφή Χρήστη</h2>

<form method="POST" action="register.php" onsubmit="return validateForm()">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Κωδικός:</label>
    <input type="password" id="password" name="password" required>

    <label for="confirm_password">Επιβεβαίωση Κωδικού:</label>
    <input type="password" id="confirm_password" name="confirm_password" required>

    <button type="submit">Εγγραφή</button>
</form>

<p class="error"><?php echo $message; ?></p>

<script>
    function validateForm() {
        let password = document.getElementById("password").value;
        let confirmPassword = document.getElementById("confirm_password").value;

        if (password.length < 10) {
            alert("Ο κωδικός πρέπει να έχει τουλάχιστον 10 χαρακτήρες!");
            return false;
        }
        if (!/^[a-zA-Z0-9!@_-]+$/.test(password)) {
            alert("Ο κωδικός περιέχει μη επιτρεπτούς χαρακτήρες!");
            return false;
        }
        if (password !== confirmPassword) {
            alert("Τα passwords δεν ταιριάζουν!");
            return false;
        }
        return true;
    }
</script>
<a href="index.php">Επιστροφή</a>
<a href="activate.php">Ενεργοποίηση λογαριασμού</a>
</body>
</html>