<?php 
include '../includes/header.php'; 
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login to make a reservation");
    exit();
}

if (!isset($_GET['room_id'])) {
    header("Location: rooms.php");
    exit();
}

$room_id = $_GET['room_id'];
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
    echo "<div class='alert alert-danger'>Room not found.</div>";
    include '../includes/footer.php';
    exit();
}

$max_guests = $room['capacity'] ?? 2;
?>

<div class="form-container" style="max-width: 700px;">
    <h2 style="text-align: center; margin-bottom: 1.5rem; color: var(--primary-color);">Book Your Stay</h2>
    
    <div style="display: flex; gap: 2rem; margin-bottom: 2rem; background: #f8f9fa; padding: 1.5rem; border-radius: 12px; align-items: center;">
        <div style="flex: 1;">
            <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($room['type']); ?></h3>
            <p style="color: #666; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($room['description']); ?></p>
            <div style="font-size: 0.9rem; color: #888;">
                <i class="fas fa-user-friends"></i> Max <?php echo $max_guests; ?> Guests
            </div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--accent-color);">$<?php echo number_format($room['price'], 2); ?></div>
            <div style="font-size: 0.9rem; color: #666;">per night</div>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <form action="../actions/reserve_action.php" method="POST">
        <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="check_in">Check-in Date</label>
                <input type="date" id="check_in" name="check_in" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="form-group">
                <label for="check_out">Check-out Date</label>
                <input type="date" id="check_out" name="check_out" class="form-control" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="guests">Number of Guests</label>
            <select name="guests" id="guests" class="form-control">
                <?php for($i=1; $i<=$max_guests; $i++): ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?> Person<?php echo $i>1?'s':''; ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="special_requests">Special Requests (Optional)</label>
            <textarea name="special_requests" id="special_requests" class="form-control" rows="3" placeholder="e.g., Late check-in, extra pillows..."></textarea>
        </div>

        <div style="margin: 2rem 0; padding: 1rem; background: #fff; border: 1px solid #eee; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-weight: 500;">Total Price:</span>
            <span style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">$<span id="total_price">0.00</span></span>
        </div>

        <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem; padding: 1rem;">Confirm Reservation</button>
    </form>
</div>

<script>
    const pricePerNight = <?php echo $room['price']; ?>;
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const totalSpan = document.getElementById('total_price');

    function calculateTotal() {
        const checkIn = new Date(checkInInput.value);
        const checkOut = new Date(checkOutInput.value);

        if (checkIn && checkOut && checkOut > checkIn) {
            const diffTime = Math.abs(checkOut - checkIn);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
            const total = diffDays * pricePerNight;
            totalSpan.textContent = total.toFixed(2);
        } else {
            totalSpan.textContent = "0.00";
        }
    }

    checkInInput.addEventListener('change', calculateTotal);
    checkOutInput.addEventListener('change', calculateTotal);
</script>

<?php include '../includes/footer.php'; ?>
