<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_POST["booking_id"])) {
    header("Location: my_registrations.php");
    exit();
}

$bookingId  = $_POST["booking_id"];
$userId     = $_SESSION["user_id"] ?? null;
$guestEmail = $_SESSION["guest_email"] ?? null;

if ($userId) {
    $stmt = $conn->prepare(
        "UPDATE registrations SET status = 'Cancelled'
         WHERE booking_id = ? AND user_id = ?"
    );
    $stmt->bind_param("si", $bookingId, $userId);
} elseif ($guestEmail) {
    $stmt = $conn->prepare(
        "UPDATE registrations SET status = 'Cancelled'
         WHERE booking_id = ? AND email = ?"
    );
    $stmt->bind_param("ss", $bookingId, $guestEmail);
} else {
    header("Location: my_registrations.php");
    exit();
}

$stmt->execute();
$stmt->close();

header("Location: my_registrations.php");
exit();
?>