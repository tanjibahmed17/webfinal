<?php
require_once "config.php";
$pageTitle = "Booking Success";
require "includes/header.php";

$bookingId = $_GET["booking"] ?? "";
$name      = $_GET["name"] ?? "";
$event     = $_GET["event"] ?? "";
?>
<h1>Registration Successful</h1>
<p><strong>Attendee:</strong> <?php echo htmlspecialchars($name); ?></p>
<p><strong>Event:</strong> <?php echo htmlspecialchars($event); ?></p>
<p><strong>Booking ID:</strong> <?php echo htmlspecialchars($bookingId); ?></p>
<p>
  <a href="my_registrations.php">View My Tickets</a> |
  <a href="events.php">Browse Events</a>
</p>
<?php require "includes/footer.php"; ?>