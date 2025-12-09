<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        header("Location: ../pages/register.php?error=All fields are required");
        exit();
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        header("Location: ../pages/register.php?error=Email already registered");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password]);
        header("Location: ../pages/login.php?success=Registration successful! Please login.");
        exit();
    } catch (PDOException $e) {
        header("Location: ../pages/register.php?error=Registration failed: " . $e->getMessage());
        exit();
    }
} else {
    header("Location: ../pages/register.php");
    exit();
}
?>
