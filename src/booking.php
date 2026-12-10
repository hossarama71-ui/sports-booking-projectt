<?php
include 'db.php';

$message = "";
$errors = [];
$edit_booking = null;

// DELETE booking (via GET)
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id = ?");
    $stmt->bind_param("i", $del_id);
    if ($stmt->execute()) {
        $message = "Booking cancelled and deleted successfully.";
    }
    $stmt->close();
}

// Fetch booking for EDIT (via GET)
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE booking_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $edit_booking = $res->fetch_assoc();
    $stmt->close();
}

// INSERT or UPDATE booking (via POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars(trim($_POST['fullname'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $court_id = intval($_POST['court'] ?? 0);
    $bdate = trim($_POST['bdate'] ?? '');
    $btime = trim($_POST['btime'] ?? '');

    // Server-side validation
    if ($fullname === '') {
        $errors[] = "Full name is required.";
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone number must be exactly 10 digits.";
    }
    if ($court_id <= 0) {
        $errors[] = "Please select a valid court.";
    }
    if ($bdate === '') {
        $errors[] = "Booking date is required.";
    }
    if ($btime === '') {
        $errors[] = "Booking time is required.";
    }

    if (empty($errors)) {
        if (!empty($_POST['booking_id'])) {
            $bid = intval($_POST['booking_id']);
            $stmt = $conn->prepare("UPDATE bookings SET fullname = ?, phone = ?, court_id = ?, booking_date = ?, booking_time = ? WHERE booking_id = ?");
            $stmt->bind_param("ssissi", $fullname, $phone, $court_id, $bdate, $btime, $bid);
            if ($stmt->execute()) {
                $message = "Booking updated successfully!";
                $edit_booking = null;
            }
            $stmt->close();
        } else {
            $stmt = $conn->prepare("INSERT INTO bookings (fullname, phone, court_id, booking_date, booking_time) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $fullname, $phone, $court_id, $bdate, $btime);
            if ($stmt->execute()) {
                $message = "Booking confirmed and saved to database!";
            }
            $stmt->close();
        }
    }
}

$courts_list = $conn->query("SELECT * FROM courts ORDER BY court_name ASC");
$bookings_list = $conn->query("SELECT b.*, c.court_name, c.price_per_hour FROM bookings b JOIN courts c ON b.court_id = c.court_id ORDER BY b.booking_date DESC, b.booking_time ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Now - PlayGround Booking</title>
    <link rel="stylesheet" href="stylee.css">
    <style>
        .error-message {
            color: red;
            font-size: 12px;
            display: none;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <header>
        <h1>PlayGround Booking System</h1>
        <nav>
            <a href="m1.php">Home</a>
            <a href="cor.php">Courts & Prices</a>
            <a href="booking.php" class="active">Book Now</a>
            <a href="contact.php">Contact Us</a>
        </nav>
    </header>

    <main>
        <h2><?php echo $edit_booking ? 'Edit Booking #' . $edit_booking['booking_id'] : 'Book a Court'; ?></h2>
        <p>Please fill out the form below to request or update a court reservation:</p>

        <?php if ($message !== ''): ?>
            <div style="background-color: honeydew; color: darkgreen; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <strong><?php echo $message; ?></strong>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div style="background-color: mistyrose; color: darkred; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
                <?php foreach ($errors as $err): ?>
                    <p style="margin: 3px 0;"><?php echo $err; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="bookingForm" method="POST" action="booking.php">
            <?php if ($edit_booking): ?>
                <input type="hidden" name="booking_id" value="<?php echo $edit_booking['booking_id']; ?>">
            <?php endif; ?>

            <div style="margin-bottom: 15px;">
                <label for="fullname">Full Name:</label><br>
                <input type="text" id="fullname" name="fullname" placeholder="Enter your name" value="<?php echo $edit_booking ? htmlspecialchars($edit_booking['fullname']) : ''; ?>">
                <div id="fullnameError" class="error-message"></div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="phone">Phone Number:</label><br>
                <input type="text" id="phone" name="phone" placeholder="05XXXXXXXX" value="<?php echo $edit_booking ? htmlspecialchars($edit_booking['phone']) : ''; ?>">
                <div id="phoneError" class="error-message"></div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="court">Select Court:</label><br>
                <select id="court" name="court">
                    <?php while ($c = $courts_list->fetch_assoc()): ?>
                        <option value="<?php echo $c['court_id']; ?>" <?php if ($edit_booking && $edit_booking['court_id'] == $c['court_id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($c['court_name']) . ' (' . htmlspecialchars($c['court_type']) . ') - $' . $c['price_per_hour'] . '/hr'; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <div id="courtSummary" style="font-size: 13px; color: darkcyan; margin-top: 5px;"></div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="bdate">Booking Date:</label><br>
                <input type="date" id="bdate" name="bdate" value="<?php echo $edit_booking ? $edit_booking['booking_date'] : ''; ?>">
                <div id="bdateError" class="error-message"></div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="btime">Time Slot:</label><br>
                <input type="time" id="btime" name="btime" value="<?php echo $edit_booking ? $edit_booking['booking_time'] : ''; ?>">
                <div id="btimeError" class="error-message"></div>
                <div id="availabilityMsg" style="font-size: 13px; margin-top: 5px; font-weight: bold;"></div>
            </div>

            <button type="submit"><?php echo $edit_booking ? 'Update Booking' : 'Submit Request'; ?></button>
            <?php if ($edit_booking): ?>
                <a href="booking.php" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </form>

        <hr style="margin: 30px 0;">

        <h2>Current Bookings</h2>
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = $bookings_list->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $b['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($b['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($b['phone']); ?></td>
                    <td><?php echo htmlspecialchars($b['court_name']); ?></td>
                    <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
                    <td><?php echo htmlspecialchars($b['booking_time']); ?></td>
                    <td>
                        <a href="booking.php?edit_id=<?php echo $b['booking_id']; ?>">Edit</a> |
                        <a href="booking.php?delete_id=<?php echo $b['booking_id']; ?>" onclick="return confirm('Cancel this booking?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2026 Web Programming Project. All rights reserved.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>