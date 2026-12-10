<?php
include 'db.php';

$court_id = isset($_GET['court_id']) ? intval($_GET['court_id']) : 0;
$bdate = isset($_GET['bdate']) ? trim($_GET['bdate']) : '';
$btime = isset($_GET['btime']) ? trim($_GET['btime']) : '';

if ($court_id > 0 && $bdate !== '' && $btime !== '') {
    $stmt = $conn->prepare("SELECT booking_id FROM bookings WHERE court_id = ? AND booking_date = ? AND booking_time = ?");
    $stmt->bind_param("iss", $court_id, $bdate, $btime);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "booked";
    } else {
        echo "available";
    }
    $stmt->close();
}
?>