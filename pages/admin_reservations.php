<?php 
include '../includes/header.php'; 
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

$stmt = $pdo->query("
    SELECT r.*, u.email, rm.room_number 
    FROM reservations r 
    JOIN users u ON r.user_id = u.id 
    JOIN rooms rm ON r.room_id = rm.id 
    ORDER BY r.created_at DESC
");
$reservations = $stmt->fetchAll();
?>

<h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Manage Reservations</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success" style="max-width: 1000px; margin: 0 auto 1.5rem auto;"><?php echo htmlspecialchars($_GET['success']); ?></div>
<?php endif; ?>

<div class="table-container" style="max-width: 1200px; margin: 0 auto;">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $res): ?>
                <tr>
                    <td><?php echo $res['id']; ?></td>
                    <td><?php echo htmlspecialchars($res['email']); ?></td>
                    <td><?php echo htmlspecialchars($res['room_number']); ?></td>
                    <td><?php echo htmlspecialchars($res['check_in']); ?></td>
                    <td><?php echo htmlspecialchars($res['check_out']); ?></td>
                    <td>$<?php echo number_format($res['total_price'], 2); ?></td>
                    <td>
                        <span class="room-status status-<?php echo strtolower($res['status']); ?>">
                            <?php echo ucfirst($res['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($res['status'] === 'pending'): ?>
                            <a href="../actions/admin_reservation_action.php?action=confirm&id=<?php echo $res['id']; ?>" class="btn btn-confirm action-btn">Confirm</a>
                        <?php endif; ?>
                        
                        <?php if ($res['status'] !== 'canceled'): ?>
                            <a href="../actions/admin_reservation_action.php?action=cancel&id=<?php echo $res['id']; ?>" class="btn btn-delete action-btn" onclick="return confirm('Cancel this reservation?');">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
