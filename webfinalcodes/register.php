<?php
require_once "config.php";
$pageTitle = "Register";
require "includes/header.php";

$preSelected = $_GET["event"] ?? "";
$res = $conn->query("SELECT * FROM events ORDER BY date ASC");
$events = [];
while ($row = $res->fetch_assoc()) {
    $events[] = $row;
}
?>
<h1>Event Registration</h1>
<p>Fill in the form below to register for an event.</p>

<form action="process_register.php" method="post" novalidate>
  <fieldset>
    <legend>Personal Information</legend>

    <p>
      <label for="fullName">Full Name:</label>
      <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
    </p>

    <p>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required placeholder="you@example.com">
    </p>

    <p>
      <label for="phone">Phone:</label>
      <input type="tel" id="phone" name="phone" required placeholder="11-digit mobile number">
    </p>
  </fieldset>

  <fieldset>
    <legend>Event Selection</legend>

    <p>
      <label for="event">Choose Event:</label>
      <select id="event" name="event" required>
        <option value="">-- Select an event --</option>
        <?php foreach ($events as $e): ?>
          <option value="<?php echo htmlspecialchars($e["id"]); ?>"
            <?php if ($preSelected == $e["id"]) echo "selected"; ?>>
            <?php echo htmlspecialchars($e["name"] . " (" . $e["date"] . ")"); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>

    <p>
      <label for="ticketType">Ticket Type:</label>
      <select id="ticketType" name="ticketType" required>
        <option value="">-- Select ticket type --</option>
        <option value="standard">Standard</option>
        <option value="premium">Premium</option>
        <option value="vip">VIP</option>
      </select>
    </p>

    <p>
      <label for="quantity">Number of Tickets:</label>
      <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" required>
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
        <input type="checkbox" id="terms" name="terms" required>
        I agree to the terms &amp; conditions.
      </label>
    </p>
  </fieldset>

  <p>
    <button type="submit">Submit Registration</button>
    <button type="reset">Reset Form</button>
  </p>
</form>
<?php require "includes/footer.php"; ?>