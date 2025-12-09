<?php
require_once 'includes/config.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $updates = [
        101 => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&w=1000&q=80', // Classic Single
        102 => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1000&q=80', // Standard Double
        201 => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1000&q=80', // Executive Suite
        202 => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1000&q=80'  // Family Deluxe
    ];

    $stmt = $pdo->prepare("UPDATE rooms SET image_path = ? WHERE room_number = ?");

    foreach ($updates as $room_num => $url) {
        $stmt->execute([$url, $room_num]);
        echo "Updated Room $room_num with image.<br>";
    }

    echo "All room images updated successfully.";

} catch(PDOException $e) {
    die("Error updating images: " . $e->getMessage());
}
?>
