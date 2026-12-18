<?php
session_start();
require_once "config.php";

// Only logged-in users can book tickets
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Get the user's details to fill the form
$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($user == null) {
    // The account no longer exists, so log out
    header("Location: logout.php");
    exit;
}

// Event chosen on the details page (register.php?event=3), if any
$selected_event = $_GET["event"] ?? "";

// Only upcoming events can be booked (fixed query, so query() is enough)
$sql = "SELECT id, name, event_date FROM events WHERE event_date >= CURDATE() ORDER BY event_date";
$events = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventHub | Register</title>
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
    <h1>Event Registration</h1>
    <p>Fill in the form below to register for an event.</p>

    <form action="process_register.php" method="POST">
      <fieldset>
        <legend>Personal Information</legend>

        <p>
          <label for="fullName">Full Name:</label>
          <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($user["name"]); ?>">
        </p>

        <p>
          <label for="email">Email:</label>
          <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>">
        </p>

        <p>
          <label for="phone">Phone:</label>
          <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user["phone"]); ?>" placeholder="11-digit mobile number">
        </p>
      </fieldset>

      <fieldset>
        <legend>Event Selection</legend>

        <p>
          <label for="event">Choose Event:</label>
          <select id="event" name="event">
            <option value="">-- Select an event --</option>
            <?php while ($row = $events->fetch_assoc()): ?>
              <option value="<?php echo $row["id"]; ?>" <?php if ($selected_event == $row["id"]) echo "selected"; ?>>
                <?php echo htmlspecialchars($row["name"] . " (" . $row["event_date"] . ")"); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </p>

        <p>
          <label for="ticketType">Ticket Type:</label>
          <select id="ticketType" name="ticketType">
            <option value="">-- Select ticket type --</option>
            <option value="Standard">Standard</option>
            <option value="Premium">Premium</option>
            <option value="VIP">VIP</option>
          </select>
        </p>

        <p>
          <label for="quantity">Number of Tickets:</label>
          <input type="number" id="quantity" name="quantity" min="1" max="10" value="1">
        </p>
      </fieldset>

      <fieldset>
        <legend>Additional Information</legend>

        <p>
          <label for="notes">Special Requests (optional):</label>
          <textarea id="notes" name="notes" rows="4" placeholder="Any dietary needs, accessibility requests, etc."></textarea>
        </p>

        <p>
          <label>
            <input type="checkbox" id="terms" name="terms" value="yes">
            I agree to the terms &amp; conditions.
          </label>
        </p>
      </fieldset>

      <p>
        <button type="submit">Submit Registration</button>
        <button type="reset">Reset Form</button>
      </p>
    </form>
  </main>
</body>
</html>
<?php $conn->close(); ?>
