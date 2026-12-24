<?php
require_once "config.php";
$pageTitle = "My Registrations";
require "includes/header.php";

$userId = $_SESSION["user_id"] ?? null;
$guestEmail = $_SESSION["guest_email"] ?? null;

if ($userId) {
    $stmt = $conn->prepare("SELECT * FROM registrations WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $userId);
} elseif ($guestEmail) {
    $stmt = $conn->prepare("SELECT * FROM registrations WHERE email = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $guestEmail);
} else {
    echo "<h1>My Registrations</h1>";
    echo "<p>Please <a href='login.php'>login</a> or <a href='register.php'>register</a> first.</p>";
    require "includes/footer.php";
    exit();
}

$stmt->execute();
$res = $stmt->get_result();
?>
<h1>My Registrations</h1>
<p>Below are the events you have registered for.</p>

<table id="registrationsTable">
  <thead>
    <tr>
      <th>Booking ID</th>
      <th>Event</th>
      <th>Date</th>
      <th>Ticket Type</th>
      <th>Quantity</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody id="registrationsBody">
    <?php if ($res->num_rows == 0): ?>
      <tr><td colspan="6">You have no registrations yet.</td></tr>
    <?php else: ?>
      <?php while ($b = $res->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($b["booking_id"]); ?></td>
          <td><?php echo htmlspecialchars($b["event_name"]); ?></td>
          <td><?php echo htmlspecialchars($b["event_date"]); ?></td>
          <td><?php echo htmlspecialchars($b["ticket_type"]); ?></td>
          <td><?php echo htmlspecialchars($b["quantity"]); ?></td>
          <td>
            <?php echo htmlspecialchars($b["status"]); ?>
            <?php if ($b["status"] === "Confirmed"): ?>
              <form action="cancel_booking.php" method="post" style="display:inline;"
                    onsubmit="return confirm('Do you want to cancel this booking?');">
                <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($b["booking_id"]); ?>">
                <button type="submit">Cancel</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php endif; ?>
  </tbody>
</table>

<p>
  <a href="events.php">Browse Events</a> |
  <a href="register.php">Register for an Event</a>
</p>
<?php require "includes/footer.php"; ?>