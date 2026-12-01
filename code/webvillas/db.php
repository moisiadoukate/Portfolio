<?php
$host = "localhost";
$dbname = "webvillas";
$username = "root";  // Προεπιλογή χρήστη στο XAMPP
$password = "";      // Κενός κωδικός στο XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Σφάλμα σύνδεσης: " . $e->getMessage());
}
?>
