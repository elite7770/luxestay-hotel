<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $reservation_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Verify ownership
    $stmt = $pdo->prepare("SELECT id FROM reservations WHERE id = ? AND user_id = ?");
    $stmt->execute([$reservation_id, $user_id]);
    
    if ($stmt->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE reservations SET status = 'canceled' WHERE id = ?");
        $update->execute([$reservation_id]);
        header("Location: ../pages/my_reservations.php?success=Reservation canceled successfully");
    } else {
        header("Location: ../pages/my_reservations.php?error=Invalid reservation");
    }
} else {
    header("Location: ../pages/my_reservations.php");
}
exit();
?>
