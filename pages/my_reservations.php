<?php 
include '../includes/header.php'; 
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT r.*, rm.type, rm.room_number 
    FROM reservations r 
    JOIN rooms rm ON r.room_id = rm.id 
    WHERE r.user_id = ? 
    ORDER BY r.check_in DESC
");
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll();
?>

<h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">My Reservations</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success" style="max-width: 800px; margin: 0 auto 1.5rem auto;">
        <?php echo htmlspecialchars($_GET['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger" style="max-width: 800px; margin: 0 auto 1.5rem auto;">
        <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php endif; ?>

<div class="table-container" style="max-width: 1000px; margin: 0 auto;">
    <?php if (count($reservations) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($res['room_number']); ?></td>
                        <td><?php echo htmlspecialchars($res['type']); ?></td>
                        <td><?php echo htmlspecialchars($res['check_in']); ?></td>
                        <td><?php echo htmlspecialchars($res['check_out']); ?></td>
                        <td>$<?php echo number_format($res['total_price'], 2); ?></td>
                        <td>
                            <span class="room-status status-<?php echo strtolower($res['status']); ?>">
                                <?php echo ucfirst($res['status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($res['status'] === 'pending' || $res['status'] === 'confirmed'): ?>
                                <a href="../actions/cancel_reservation.php?id=<?php echo $res['id']; ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('Are you sure you want to cancel this reservation?');">
                                   Cancel
                                </a>
                            <?php else: ?>
                                <span style="color: #999;">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; padding: 2rem;">You have no reservations yet.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
