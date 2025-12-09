<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = $_POST['guests'];
    $special_requests = $_POST['special_requests'];
    $user_id = $_SESSION['user_id'];

    // 1. Validate dates
    $start_date = new DateTime($check_in);
    $end_date = new DateTime($check_out);
    $today = new DateTime();
    $today->setTime(0, 0, 0);

    if ($start_date < $today) {
        header("Location: ../pages/reservation.php?room_id=$room_id&error=Check-in date cannot be in the past");
        exit();
    }

    if ($end_date <= $start_date) {
        header("Location: ../pages/reservation.php?room_id=$room_id&error=Check-out date must be after check-in date");
        exit();
    }

    // 2. Check availability
    $sql = "SELECT id FROM reservations 
            WHERE room_id = ? 
            AND status != 'canceled' 
            AND (check_in < ? AND check_out > ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$room_id, $check_out, $check_in]);

    if ($stmt->rowCount() > 0) {
        header("Location: ../pages/reservation.php?room_id=$room_id&error=Room is not available for these dates");
        exit();
    }

    // 3. Calculate Total Price
    $stmt = $pdo->prepare("SELECT price FROM rooms WHERE id = ?");
    $stmt->execute([$room_id]);
    $room = $stmt->fetch();
    
    if (!$room) {
        header("Location: ../pages/rooms.php?error=Room not found");
        exit();
    }

    $interval = $start_date->diff($end_date);
    $nights = $interval->days;
    $total_price = $nights * $room['price'];

    // 4. Insert Reservation
    try {
        $stmt = $pdo->prepare("INSERT INTO reservations (user_id, room_id, check_in, check_out, total_price, guests, special_requests, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$user_id, $room_id, $check_in, $check_out, $total_price, $guests, $special_requests]);
        
        header("Location: ../pages/my_reservations.php?success=Reservation successful!");
        exit();
    } catch (PDOException $e) {
        header("Location: ../pages/reservation.php?room_id=$room_id&error=Booking failed: " . $e->getMessage());
        exit();
    }

} else {
    header("Location: ../pages/rooms.php");
    exit();
}
?>
