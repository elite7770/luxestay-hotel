<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];

    if ($action === 'confirm') {
        $stmt = $pdo->prepare("UPDATE reservations SET status = 'confirmed' WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Reservation confirmed";
    } elseif ($action === 'cancel') {
        $stmt = $pdo->prepare("UPDATE reservations SET status = 'canceled' WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Reservation canceled";
    }

    header("Location: ../pages/admin_reservations.php?success=$msg");
} else {
    header("Location: ../pages/admin_reservations.php");
}
exit();
?>
