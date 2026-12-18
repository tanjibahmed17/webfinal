<?php
session_start();
require_once "config.php";

// Only logged-in users can see their bookings
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$booking = null;

// The booking id comes from the URL (booking_success.php?id=5)
$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($id !== false) {
    // JOIN gets the event name, date and location together with the booking.
    // "AND r.user_id = ?" makes sure users can only see their own booking.
    $sql = "SELECT r.id, r.full_name, r.ticket_type, r.quantity, r.status,
                   e.name AS event_name, e.event_date, e.location
            FROM registrations r
            JOIN events e ON r.event_id = e.id
            WHERE r.id = ? AND r.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventHub | Booking Confirmed</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>EventHub</h1>
    <p>
      <a href="index.php">Home</a> |
      <a href="events.php">Events</a> |
      <a href="register.php">Register</a> |
      <a href="my_registrations.php">My Tickets</a> |
      <a href="admin.php">Admin</a> |
      <a href="login.php">Login</a> |
      <a href="logout.php">Logout</a>
    </p>
  </header>

  <main>
    <?php if ($booking == null): ?>

      <h1>Booking not found</h1>
      <p><a href="my_registrations.php">Go to My Tickets</a></p>

    <?php else: ?>

      <h1>Registration Successful</h1>
      <p>Thank you, <?php echo htmlspecialchars($booking["full_name"]); ?>! Your booking is confirmed.</p>

      <ul>
        <li><strong>Booking ID:</strong> <?php echo $booking["id"]; ?></li>
        <li><strong>Event:</strong> <?php echo htmlspecialchars($booking["event_name"]); ?></li>
        <li><strong>Date:</strong> <?php echo htmlspecialchars($booking["event_date"]); ?></li>
        <li><strong>Location:</strong> <?php echo htmlspecialchars($booking["location"]); ?></li>
        <li><strong>Ticket Type:</strong> <?php echo htmlspecialchars($booking["ticket_type"]); ?></li>
        <li><strong>Quantity:</strong> <?php echo $booking["quantity"]; ?></li>
        <li><strong>Status:</strong> <?php echo htmlspecialchars($booking["status"]); ?></li>
      </ul>

      <p>
        <a href="my_registrations.php">View My Tickets</a> |
        <a href="events.php">Browse More Events</a>
      </p>

    <?php endif; ?>
  </main>
</body>
</html>
