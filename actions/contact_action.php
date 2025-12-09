<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Basic Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        header("Location: ../pages/contact.php?error=All fields are required");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../pages/contact.php?error=Invalid email format");
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);

        header("Location: ../pages/contact.php?success=Your message has been sent successfully! We will get back to you soon.");
        exit();

    } catch (PDOException $e) {
        header("Location: ../pages/contact.php?error=Failed to send message: " . $e->getMessage());
        exit();
    }

} else {
    header("Location: ../pages/contact.php");
    exit();
}
?>
