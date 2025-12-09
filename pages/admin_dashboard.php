<?php 
include '../includes/header.php'; 
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

// Stats
$rooms_count = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$reservations_count = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$pending_count = $pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'")->fetchColumn();
?>

<h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Admin Dashboard</h2>

<div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; margin-bottom: 3rem;">
    <div style="background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); text-align: center; min-width: 200px;">
        <h3 style="font-size: 2.5rem; color: var(--accent-color);"><?php echo $rooms_count; ?></h3>
        <p>Total Rooms</p>
    </div>
    <div style="background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); text-align: center; min-width: 200px;">
        <h3 style="font-size: 2.5rem; color: var(--accent-color);"><?php echo $reservations_count; ?></h3>
        <p>Total Reservations</p>
    </div>
    <div style="background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); text-align: center; min-width: 200px;">
        <h3 style="font-size: 2.5rem; color: var(--danger);"><?php echo $pending_count; ?></h3>
        <p>Pending Bookings</p>
    </div>
</div>

<div style="text-align: center;">
    <a href="admin_rooms.php" class="btn" style="margin: 0 1rem;">Manage Rooms</a>
    <a href="admin_reservations.php" class="btn" style="margin: 0 1rem;">Manage Reservations</a>
</div>

<?php include '../includes/footer.php'; ?>
