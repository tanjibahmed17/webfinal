<?php
session_start();
require_once "config.php";

// Only logged-in users can see their bookings
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Message after cancel_booking.php sends the user back here
$message = "";
if (isset($_GET["cancelled"])) {
    $message = "Your booking has been cancelled.";
} elseif (isset($_GET["error"])) {
    $message = "This booking could not be cancelled.";
}

// Only this user's bookings, newest first
$sql = "SELECT r.id, r.ticket_type, r.quantity, r.status,
               e.name AS event_name, e.event_date
        FROM registrations r
        JOIN events e ON r.event_id = e.id
        WHERE r.user_id = ?
        ORDER BY r.id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventHub | My Registrations</title>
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
    <h1>My Registrations</h1>
    <p>Below are the events you have registered for.</p>

    <?php if ($message): ?>
      <p><b><?php echo htmlspecialchars($message); ?></b></p>
    <?php endif; ?>

    <?php if ($result->num_rows == 0): ?>

      <p>You have no registrations yet.</p>

    <?php else: ?>

      <table border="1">
        <thead>
          <tr>
            <th>Booking ID</th>
            <th>Event</th>
            <th>Date</th>
            <th>Ticket Type</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row["id"]; ?></td>
              <td><?php echo htmlspecialchars($row["event_name"]); ?></td>
              <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
              <td><?php echo htmlspecialchars($row["ticket_type"]); ?></td>
              <td><?php echo $row["quantity"]; ?></td>
              <td><?php echo htmlspecialchars($row["status"]); ?></td>
              <td>
                <?php if ($row["status"] == "Confirmed"): ?>
                  <!-- Cancel is a small POST form with the booking id hidden inside -->
                  <form action="cancel_booking.php" method="POST" onsubmit="return confirm('Do you want to cancel this booking?');">
                    <input type="hidden" name="booking_id" value="<?php echo $row["id"]; ?>">
                    <button type="submit">Cancel</button>
                  </form>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>

    <?php endif; ?>

    <p>
      <a href="events.php">Browse Events</a> |
      <a href="register.php">Register for an Event</a>
    </p>
  </main>
</body>
</html>
<?php $conn->close(); ?>
