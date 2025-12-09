<?php 
include '../includes/header.php'; 
include '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit();
}

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
    try {
        $stmt->execute([$id]);
        $success = "Room deleted successfully";
    } catch (PDOException $e) {
        $error = "Cannot delete room: " . $e->getMessage();
    }
}

// Handle Addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = $_POST['room_number'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];
    $size = $_POST['size'];
    
    // Handle Amenities (Array to CSV)
    $amenities = isset($_POST['amenities']) ? implode(',', $_POST['amenities']) : '';

    // Handle Image Upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $target_dir = "../assets/images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = "room_" . $room_number . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $target_file; // Store relative path or full path as needed
        }
    }

    $stmt = $pdo->prepare("INSERT INTO rooms (room_number, type, price, status, description, capacity, size, amenities, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$room_number, $type, $price, $status, $description, $capacity, $size, $amenities, $image_path]);
        $success = "Room added successfully";
    } catch (PDOException $e) {
        $error = "Error adding room: " . $e->getMessage();
    }
}

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_number")->fetchAll();
?>

<h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Manage Rooms</h2>

<?php if (isset($success)): ?>
    <div class="alert alert-success" style="max-width: 800px; margin: 0 auto 1.5rem auto;"><?php echo $success; ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-danger" style="max-width: 800px; margin: 0 auto 1.5rem auto;"><?php echo $error; ?></div>
<?php endif; ?>

<div class="table-container" style="max-width: 1200px; margin: 0 auto 3rem auto;">
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Room #</th>
                <th>Type</th>
                <th>Price</th>
                <th>Cap.</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $room): ?>
                <tr>
                    <td>
                        <?php if($room['image_path']): ?>
                            <img src="<?php echo htmlspecialchars($room['image_path']); ?>" alt="Room" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <span style="color: #ccc;">No Img</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($room['room_number']); ?></td>
                    <td><?php echo htmlspecialchars($room['type']); ?></td>
                    <td>$<?php echo number_format($room['price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($room['capacity']); ?></td>
                    <td><?php echo ucfirst($room['status']); ?></td>
                    <td>
                        <a href="?delete=<?php echo $room['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this room?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="form-container" style="max-width: 800px;">
    <h3 style="margin-bottom: 1rem;">Add New Room</h3>
    <form method="POST" enctype="multipart/form-data">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label>Room Number</label>
                <input type="number" name="room_number" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Type</label>
                <select name="type" class="form-control">
                    <option value="Single">Single</option>
                    <option value="Double">Double</option>
                    <option value="Suite">Suite</option>
                    <option value="Deluxe">Deluxe</option>
                    <option value="Family">Family</option>
                </select>
            </div>
            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="available">Available</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="form-group">
                <label>Capacity (Persons)</label>
                <input type="number" name="capacity" class="form-control" value="2" required>
            </div>
            <div class="form-group">
                <label>Size (e.g., 30 sqm)</label>
                <input type="text" name="size" class="form-control" value="30 sqm">
            </div>
        </div>
        
        <div class="form-group">
            <label>Amenities</label>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 0.5rem;">
                <label><input type="checkbox" name="amenities[]" value="wifi"> WiFi</label>
                <label><input type="checkbox" name="amenities[]" value="tv"> TV</label>
                <label><input type="checkbox" name="amenities[]" value="ac"> A/C</label>
                <label><input type="checkbox" name="amenities[]" value="safe"> Safe</label>
                <label><input type="checkbox" name="amenities[]" value="minibar"> Minibar</label>
                <label><input type="checkbox" name="amenities[]" value="jacuzzi"> Jacuzzi</label>
                <label><input type="checkbox" name="amenities[]" value="kitchen"> Kitchen</label>
            </div>
        </div>

        <div class="form-group">
            <label>Room Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn">Add Room</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
