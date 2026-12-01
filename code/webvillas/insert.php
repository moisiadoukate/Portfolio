<?php
include 'db.php';

$username = "john_doe";
$email = "johndoe@example.com";
$password = password_hash("SecurePass123!", PASSWORD_BCRYPT);
$activation_code = rand(10000, 99999);
$is_active = 0;

$sql = "INSERT INTO users (username, email, password, activation_code, is_active) 
        VALUES (:username, :email, :password, :activation_code, :is_active)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':username' => $username,
    ':email' => $email,
    ':password' => $password,
    ':activation_code' => $activation_code,
    ':is_active' => $is_active
]);

echo "Ο χρήστης εισήχθη επιτυχώς!";
?>
