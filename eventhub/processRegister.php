<?php
require_once "config.php";

$errors = [];
$saved = false;

$fullName = "";
$email = "";
$phone = "";
$event = "";
$ticketType = "";
$quantity = "1";
$notes = "";
$terms = "";

$allowed_events = [
    "summer-beats" => "Summer Beats Festival (Jul 15)",
    "tech-summit" => "Tech Innovators Summit (Aug 02)",
    "art-expo" => "Art & Craft Expo (Sep 10)",
    "food-carnival" => "Food Carnival (Oct 05)",
    "marathon" => "City Marathon 2025 (Nov 12)",
    "film-screening" => "Indie Film Screening (Dec 01)"
];

$allowed_tickets = ["standard", "premium", "vip"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $event = $_POST["event"] ?? "";
    $ticketType = $_POST["ticketType"] ?? "";
    $quantity = trim($_POST["quantity"] ?? "");
    $notes = trim($_POST["notes"] ?? "");
    $terms = $_POST["terms"] ?? "";

    if (empty($fullName)) {
        $errors[] = "Full Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9]{11}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits.";
    }

    if (empty($event)) {
        $errors[] = "Please select an event.";
    } elseif (!array_key_exists($event, $allowed_events)) {
        $errors[] = "Invalid event selection.";
    }

    if (empty($ticketType)) {
        $errors[] = "Please select a ticket type.";
    } elseif (!in_array($ticketType, $allowed_tickets)) {
        $errors[] = "Invalid ticket type.";
    }

    if ($quantity === "" || !is_numeric($quantity)) {
        $errors[] = "Number of tickets is required.";
    } else {
        $qty = (int) $quantity;
        if ($qty < 1 || $qty > 10) {
            $errors[] = "Number of tickets must be between 1 and 10.";
        }
    }

    if (empty($terms)) {
        $errors[] = "You must agree to the terms & conditions.";
    }

    if (count($errors) == 0) {
        $qty = (int) $quantity;

        $stmt = $conn->prepare("INSERT INTO registrations (full_name, email, phone, event_code, ticket_type, quantity, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $fullName, $email, $phone, $event, $ticketType, $qty, $notes);
        $stmt->execute();
        $stmt->close();

        $saved = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EventHub | Event Registration</title>
</head>
<body>

<h2>Event Registration</h2>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
    <?php if (count($errors) > 0): ?>
        <h3>Registration Failed</h3>
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    <?php elseif ($saved): ?>
        <h3>Registration Saved</h3>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullName); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
        <p><strong>Event:</strong> <?php echo htmlspecialchars($allowed_events[$event]); ?></p>
        <p><strong>Ticket Type:</strong> <?php echo htmlspecialchars($ticketType); ?></p>
        <p><strong>Quantity:</strong> <?php echo htmlspecialchars($qty); ?></p>
        <p><strong>Special Requests:</strong> <?php echo htmlspecialchars($notes); ?></p>
    <?php endif; ?>
<?php endif; ?>

<form action="processRegister.php" method="POST" novalidate>
    <fieldset>
        <legend>Personal Information</legend>

        <p>
            <label for="fullName">Full Name:</label>
            <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>" placeholder="Enter your full name">
        </p>

        <p>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="you@example.com">
        </p>

        <p>
            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="11-digit mobile number">
        </p>
    </fieldset>

    <fieldset>
        <legend>Event Selection</legend>

        <p>
            <label for="event">Choose Event:</label>
            <select id="event" name="event">
                <option value="">-- Select an event --</option>
                <?php foreach ($allowed_events as $key => $label): ?>
                    <option value="<?php echo htmlspecialchars($key); ?>" <?php if ($event === $key) echo "selected"; ?>>
                        <?php echo htmlspecialchars($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="ticketType">Ticket Type:</label>
            <select id="ticketType" name="ticketType">
                <option value="">-- Select ticket type --</option>
                <option value="standard" <?php if ($ticketType === "standard") echo "selected"; ?>>Standard</option>
                <option value="premium" <?php if ($ticketType === "premium") echo "selected"; ?>>Premium</option>
                <option value="vip" <?php if ($ticketType === "vip") echo "selected"; ?>>VIP</option>
            </select>
        </p>

        <p>
            <label for="quantity">Number of Tickets:</label>
            <input type="number" id="quantity" name="quantity" min="1" max="10" value="<?php echo htmlspecialchars($quantity); ?>">
        </p>
    </fieldset>

    <fieldset>
        <legend>Additional Information</legend>

        <p>
            <label for="notes">Special Requests (optional):</label>
            <textarea id="notes" name="notes" rows="4" placeholder="Any dietary needs, accessibility requests, etc."><?php echo htmlspecialchars($notes); ?></textarea>
        </p>

        <p>
            <label>
                <input type="checkbox" id="terms" name="terms" value="1" <?php if (!empty($terms)) echo "checked"; ?>>
                I agree to the terms &amp; conditions.
            </label>
        </p>
    </fieldset>

    <p>
        <button type="submit">Submit Registration</button>
        <button type="reset">Reset Form</button>
    </p>
</form>

</body>
</html>