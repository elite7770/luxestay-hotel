<?php 
include '../includes/db.php';
include '../includes/header.php'; 

// Fetch rooms
$stmt = $pdo->query("SELECT * FROM rooms WHERE status != 'maintenance'");
$rooms = $stmt->fetchAll();

function getAmenityIcon($amenity) {
    $icons = [
        'wifi' => 'fa-wifi',
        'tv' => 'fa-tv',
        'ac' => 'fa-snowflake',
        'safe' => 'fa-lock',
        'minibar' => 'fa-cocktail',
        'jacuzzi' => 'fa-hot-tub',
        'kitchen' => 'fa-utensils'
    ];
    return isset($icons[$amenity]) ? $icons[$amenity] : 'fa-check';
}
?>

<div style="text-align: center; margin-bottom: 3rem;">
    <h2 style="color: var(--primary-color); font-size: 2.5rem;">Our Luxurious Rooms</h2>
    <p style="color: #666; max-width: 600px; margin: 1rem auto;">Choose from our wide range of premium rooms, designed for your ultimate comfort and relaxation.</p>
</div>

<div class="rooms-grid">
    <?php foreach ($rooms as $room): ?>
        <div class="room-card">
            <div class="room-image" style="background-image: url('<?php echo $room['image_path'] ? $room['image_path'] : 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'; ?>'); position: relative;">
                <div style="position: absolute; top: 1rem; right: 1rem; background: rgba(0,0,0,0.7); color: white; padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.85rem;">
                    <i class="fas fa-user-friends"></i> <?php echo $room['capacity'] ?? 2; ?> Guests
                </div>
            </div>
            <div class="room-details">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div class="room-type"><?php echo htmlspecialchars($room['type']); ?></div>
                        <div style="font-size: 0.9rem; color: #888; margin-bottom: 0.5rem;">
                            <i class="fas fa-ruler-combined"></i> <?php echo htmlspecialchars($room['size'] ?? '30 sqm'); ?>
                        </div>
                    </div>
                    <div class="room-price">$<?php echo number_format($room['price'], 2); ?> <span style="font-size: 0.8rem; font-weight: 400; color: #666;">/ night</span></div>
                </div>
                
                <div class="room-desc"><?php echo htmlspecialchars($room['description']); ?></div>
                
                <?php if (!empty($room['amenities'])): ?>
                    <div style="margin-bottom: 1.5rem; display: flex; gap: 0.8rem; color: var(--accent-color);">
                        <?php 
                        $amenities = explode(',', $room['amenities']);
                        foreach($amenities as $am): 
                            $am = trim($am);
                            if(empty($am)) continue;
                        ?>
                            <i class="fas <?php echo getAmenityIcon($am); ?>" title="<?php echo ucfirst($am); ?>"></i>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <a href="reservation.php?room_id=<?php echo $room['id']; ?>" class="btn" style="text-align: center; width: 100%;">Book Now</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>
