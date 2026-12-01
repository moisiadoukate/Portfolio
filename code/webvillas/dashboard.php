<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { background-color: #f0f0f0; padding: 20px; border-radius: 10px; max-width: 500px; margin: auto; text-align: center; }
        .logout, .villa_form, .search_villas { display: block; margin: 10px 0; padding: 10px; background-color: #ddd; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Είσαι πλέον συνδεδεμένος.</p>
    <a class="logout" href="logout.php">Αποσύνδεση</a>
    <a class="villa_form" href="villa_form.php">Προσθήκη - Eπεξεργασία βίλας</a>
    <a class="search_villas" href="search_villas.php">Αναζήτηση βίλας</a>
</div>

</body>
</html>
