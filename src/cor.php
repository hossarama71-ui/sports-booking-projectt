<?php
include 'db.php';

$message = "";
$errors = [];
$edit_court = null;

// DELETE operation (via GET)
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM courts WHERE court_id = ?");
    $stmt->bind_param("i", $del_id);
    if ($stmt->execute()) {
        $message = "Court deleted successfully.";
    }
    $stmt->close();
}

// Fetch court for EDIT (via GET)
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM courts WHERE court_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $edit_court = $res->fetch_assoc();
    $stmt->close();
}

// INSERT or UPDATE operation (via POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $court_name = htmlspecialchars(trim($_POST['court_name'] ?? ''));
    $court_type = htmlspecialchars(trim($_POST['court_type'] ?? ''));
    $price = trim($_POST['price_per_hour'] ?? '');
    $status = htmlspecialchars(trim($_POST['status'] ?? ''));

    // Server-side validation
    if ($court_name === '') {
        $errors[] = "Court name is required.";
    }
    if ($court_type === '') {
        $errors[] = "Court type is required.";
    }
    if ($price === '' || !is_numeric($price) || floatval($price) <= 0) {
        $errors[] = "Price per hour must be a positive number.";
    }
    if (!in_array($status, ['Available', 'Reserved', 'Maintenance'])) {
        $errors[] = "Invalid court status selected.";
    }

    if (empty($errors)) {
        $price_val = floatval($price);
        if (!empty($_POST['court_id'])) {
            $cid = intval($_POST['court_id']);
            $stmt = $conn->prepare("UPDATE courts SET court_name = ?, court_type = ?, price_per_hour = ?, status = ? WHERE court_id = ?");
            $stmt->bind_param("ssdsi", $court_name, $court_type, $price_val, $status, $cid);
            if ($stmt->execute()) {
                $message = "Court updated successfully!";
                $edit_court = null;
            }
            $stmt->close();
        } else {
            $stmt = $conn->prepare("INSERT INTO courts (court_name, court_type, price_per_hour, status) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssds", $court_name, $court_type, $price_val, $status);
            if ($stmt->execute()) {
                $message = "New court added successfully!";
            }
            $stmt->close();
        }
    }
}

// SELECT & Search (via GET)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM courts WHERE court_name LIKE ? OR court_type LIKE ? ORDER BY court_id ASC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $courts_result = $stmt->get_result();
} else {
    $courts_result = $conn->query("SELECT * FROM courts ORDER BY court_id ASC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courts & Prices</title>
    <link rel="stylesheet" href="stylee.css">
</head>
<body>

    <header>
        <h1>PlayGround Booking System</h1>
        <nav>
            <a href="m1.php">Home</a>
            <a href="cor.php" class="active">Courts & Prices</a>
            <a href="booking.php">Book Now</a>
            <a href="contact.php">Contact Us</a>
        </nav>
    </header>

    <main>
        <h2>Available Courts</h2>

        <?php if ($message !== ''): ?>
            <div style="background-color: honeydew; color: darkgreen; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="background-color: mistyrose; color: darkred; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
                <?php foreach ($errors as $err): ?>
                    <p style="margin: 3px 0;"><?php echo $err; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Search Form using GET -->
        <form method="GET" action="cor.php" style="margin-bottom: 20px;">
            <label for="search">Search Courts (by name or surface type):</label>
            <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="e.g. Padel, Grass, Tennis...">
            <button type="submit">Search</button>
            <?php if ($search !== ''): ?>
                <a href="cor.php" style="margin-left: 10px;">Reset</a>
            <?php endif; ?>
        </form>

        <!-- Courts Table (SELECT) -->
        <table border="1" style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Court Name</th>
                    <th>Type / Size</th>
                    <th>Price / Hr</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $courts_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['court_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['court_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['court_type']); ?></td>
                    <td>$<?php echo number_format($row['price_per_hour'], 2); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td>
                        <a href="cor.php?edit_id=<?php echo $row['court_id']; ?>">Edit</a> |
                        <a href="cor.php?delete_id=<?php echo $row['court_id']; ?>" onclick="return confirm('Delete this court?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <hr>

        <!-- Add / Edit Court Form (INSERT & UPDATE via POST) -->
        <h3><?php echo $edit_court ? 'Edit Court #' . $edit_court['court_id'] : 'Add New Court'; ?></h3>
        <form method="POST" action="cor.php">
            <?php if ($edit_court): ?>
                <input type="hidden" name="court_id" value="<?php echo $edit_court['court_id']; ?>">
            <?php endif; ?>

            <label for="court_name">Court Name:</label>
            <input type="text" id="court_name" name="court_name" value="<?php echo $edit_court ? htmlspecialchars($edit_court['court_name']) : ''; ?>">

            <label for="court_type">Type / Size:</label>
            <input type="text" id="court_type" name="court_type" value="<?php echo $edit_court ? htmlspecialchars($edit_court['court_type']) : ''; ?>">

            <label for="price_per_hour">Price Per Hour ($):</label>
            <input type="number" step="0.01" id="price_per_hour" name="price_per_hour" value="<?php echo $edit_court ? $edit_court['price_per_hour'] : ''; ?>">

            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="Available" <?php if ($edit_court && $edit_court['status'] == 'Available') echo 'selected'; ?>>Available</option>
                <option value="Reserved" <?php if ($edit_court && $edit_court['status'] == 'Reserved') echo 'selected'; ?>>Reserved</option>
                <option value="Maintenance" <?php if ($edit_court && $edit_court['status'] == 'Maintenance') echo 'selected'; ?>>Maintenance</option>
            </select>

            <button type="submit"><?php echo $edit_court ? 'Update Court' : 'Add Court'; ?></button>
            <?php if ($edit_court): ?>
                <a href="cor.php" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Web Programming Project. All rights reserved.</p>
    </footer>

</body>
</html>