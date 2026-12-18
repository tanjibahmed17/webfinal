<?php
session_start();
require_once "config.php";

// Only logged-in users can cancel bookings
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Cancelling changes data, so only accept POST (not a simple link)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_registrations.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$booking_id = filter_var($_POST["booking_id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($booking_id === false) {
    header("Location: my_registrations.php?error=1");
    exit;
}

// "AND user_id = ?" stops users from cancelling someone else's booking.
// "AND status = 'Confirmed'" stops a booking from being cancelled twice.
$sql = "UPDATE registrations SET status = 'Cancelled'
        WHERE id = ? AND user_id = ? AND status = 'Confirmed'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$changed = $stmt->affected_rows;   // 1 if the booking was cancelled, 0 if not
$stmt->close();
$conn->close();

if ($changed == 1) {
    header("Location: my_registrations.php?cancelled=1");
} else {
    header("Location: my_registrations.php?error=1");
}
exit;
?>
