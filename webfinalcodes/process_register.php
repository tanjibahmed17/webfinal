<?php
require_once "config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName   = trim($_POST["fullName"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $phone      = trim($_POST["phone"] ?? "");
    $eventId    = $_POST["event"] ?? "";
    $ticketType = $_POST["ticketType"] ?? "";
    $quantity   = (int) ($_POST["quantity"] ?? 0);
    $notes      = trim($_POST["notes"] ?? "");
    $terms      = isset($_POST["terms"]);

    if (empty($fullName)) {
        $errors[] = "Full name must be filled out.";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $fullName)) {
        $errors[] = "Name can only have letters and spaces.";
    }

    if (empty($email)) {
        $errors[] = "Email must be filled out.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number must be filled out.";
    } elseif (!preg_match('/^[0-9]{11}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits.";
    }

    if (empty($eventId)) {
        $errors[] = "Please choose an event.";
    }

    if (empty($ticketType)) {
        $errors[] = "Please select a ticket type.";
    }

    if ($quantity < 1 || $quantity > 10) {
        $errors[] = "You can book 1 to 10 tickets only.";
    }

    if (strlen($notes) > 200) {
        $errors[] = "Special requests must be under 200 characters.";
    }

    if (!$terms) {
        $errors[] = "You must agree to the terms and conditions.";
    }

    if (count($errors) == 0) {
        $stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->bind_param("s", $eventId);
        $stmt->execute();
        $event = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$event) {
            $errors[] = "This event is no longer available.";
        } else {
            $bookingId = "EH" . time();
            $userId = $_SESSION["user_id"] ?? null;

            $stmt = $conn->prepare(
                "INSERT INTO registrations
                 (booking_id, user_id, name, email, phone, event_id, event_name, event_date, ticket_type, quantity, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "sisssssssis",
                $bookingId, $userId, $fullName, $email, $phone,
                $event["id"], $event["name"], $event["date"],
                $ticketType, $quantity, $notes
            );
            $stmt->execute();
            $stmt->close();

            if (!isset($_SESSION["user_id"])) {
                $_SESSION["guest_email"] = $email;
            }

            header(
                "Location: booking_success.php?booking=" . urlencode($bookingId) .
                "&name=" . urlencode($fullName) .
                "&event=" . urlencode($event["name"])
            );
            exit();
        }
    }
}

$pageTitle = "Registration Result";
require "includes/header.php";
?>
<h2>Registration Result</h2>
<?php
if (count($errors) > 0) {
    echo "<h3>Registration Failed</h3>";
    foreach ($errors as $e) {
        echo "<p>" . htmlspecialchars($e) . "</p>";
    }
    echo '<a href="register.php">Go Back</a>';
}
?>
<?php require "includes/footer.php"; ?>