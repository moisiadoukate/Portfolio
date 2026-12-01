<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Καλώς Ήρθες, <?php echo htmlspecialchars($username); ?>!</h1>
    <p>Αυτή είναι η προστατευμένη σελίδα σου.</p>
    <a href="villas.php">Διαχείριση Βιλών</a> |
    <a href="../logout.php">Αποσύνδεση</a>
</body>
</html>
