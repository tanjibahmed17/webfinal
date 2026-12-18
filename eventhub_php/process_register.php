<?php
session_start();
require_once "config.php";

// Only logged-in users can book tickets
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// This page only accepts the form submission
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

$errors = [];
$user_id = $_SESSION["user_id"];

// Read every value and remove extra spaces
$full_name   = trim($_POST["fullName"] ?? "");
$email       = trim($_POST["email"] ?? "");
$phone       = trim($_POST["phone"] ?? "");
$event_id    = trim($_POST["event"] ?? "");
$ticket_type = trim($_POST["ticketType"] ?? "");
$quantity    = trim($_POST["quantity"] ?? "");
$notes       = trim($_POST["notes"] ?? "");
$terms       = $_POST["terms"] ?? "";

// Full name: required, letters, spaces, dots and hyphens only, 3 to 100 characters
if ($full_name === "") {
    $errors["fullName"] = "Full name is required.";
} elseif (!preg_match("/^[a-zA-Z .-]+$/", $full_name)) {
    $errors["fullName"] = "Name can contain only letters, spaces, dots and hyphens.";
} elseif (strlen($full_name) < 3 || strlen($full_name) > 100) {
    $errors["fullName"] = "Name must be 3 to 100 characters.";
}

// Email: required, valid email format
if ($email === "") {
    $errors["email"] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Email format is not valid.";
}

// Phone: required, exactly 11 digits
if ($phone === "") {
    $errors["phone"] = "Phone number is required.";
} elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
    $errors["phone"] = "Phone number must be exactly 11 digits.";
}

// Event: required, must be an upcoming event that exists in the database
if ($event_id === "") {
    $errors["event"] = "Please choose an event.";
} elseif (filter_var($event_id, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
    $errors["event"] = "Invalid event selected.";
} else {
    $stmt = $conn->prepare("SELECT id FROM events WHERE id = ? AND event_date >= CURDATE()");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        $errors["event"] = "This event is not available for booking.";
    }
    $stmt->close();
}

// Ticket type: required, must be one of the allowed options
$allowed_types = ["Standard", "Premium", "VIP"];
if ($ticket_type === "") {
    $errors["ticketType"] = "Please select a ticket type.";
} elseif (!in_array($ticket_type, $allowed_types)) {
    $errors["ticketType"] = "Invalid ticket type selected.";
}

// Quantity: required, whole number from 1 to 10
if ($quantity === "") {
    $errors["quantity"] = "Number of tickets is required.";
} elseif (filter_var($quantity, FILTER_VALIDATE_INT,
          ["options" => ["min_range" => 1, "max_range" => 10]]) === false) {
    $errors["quantity"] = "You can book 1 to 10 tickets only.";
}

// Notes: optional, but if given it can be at most 200 characters
if ($notes !== "" && strlen($notes) > 200) {
    $errors["notes"] = "Special requests can be at most 200 characters.";
}

// Terms: the checkbox must be ticked
if ($terms === "") {
    $errors["terms"] = "You must agree to the terms and conditions.";
}

// Save only when there are no errors
if (empty($errors)) {
    $event_number    = (int)$event_id;
    $quantity_number = (int)$quantity;

    $sql = "INSERT INTO registrations (user_id, event_id, full_name, email, phone, ticket_type, quantity, notes) ";
    $sql .= "VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissssis", $user_id, $event_number, $full_name, $email, $phone, $ticket_type, $quantity_number, $notes);
    $stmt->execute();
    $booking_id = $conn->insert_id;   // the id the database gave the new row
    $stmt->close();
    $conn->close();

    // Post / Redirect / Get: reloading the success page will not book again
    header("Location: booking_success.php?id=" . $booking_id);
    exit;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventHub | Registration Failed</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>EventHub</h1>
  </header>

  <main>
    <h1>Registration Failed</h1>
    <p>Please fix the following:</p>

    <ul style="color:red;">
      <?php foreach ($errors as $field => $error): ?>
        <li><?php echo htmlspecialchars($error); ?></li>
      <?php endforeach; ?>
    </ul>

    <p><a href="register.php?event=<?php echo urlencode($event_id); ?>">Go Back</a></p>
  </main>
</body>
</html>
