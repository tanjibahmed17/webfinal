<?php
require_once "config.php";

$errors = [];
$loggedIn = false;
$userFullName = "";

$email = "";
$password = "";
$role = "user";

$allowed_roles = ["user", "admin"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    if (empty($role)) {
        $errors[] = "Please select a role.";
    } elseif (!in_array($role, $allowed_roles)) {
        $errors[] = "Invalid role selected.";
    }

    if (count($errors) == 0) {
        $stmt = $conn->prepare("SELECT full_name, password FROM users WHERE email = ? AND role = ?");
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row["password"])) {
                $loggedIn = true;
                $userFullName = $row["full_name"];
            } else {
                $errors[] = "Invalid password.";
            }
        } else {
            $errors[] = "No account found for that email and role.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EventHub | Login</title>
</head>
<body>

<h2>Login</h2>
<p>Enter your credentials to access your account.</p>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
    <?php if (count($errors) > 0): ?>
        <h3>Login Failed</h3>
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    <?php elseif ($loggedIn): ?>
        <h3>Login Successful</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($userFullName); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($role); ?></p>
    <?php endif; ?>
<?php endif; ?>

<form action="processLogin.php" method="POST" novalidate>
    <fieldset>
        <legend>Account Information</legend>

        <p>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="you@example.com">
        </p>

        <p>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
        </p>

        <p>
            <label for="role">Login As:</label>
            <select id="role" name="role">
                <option value="user" <?php if ($role === "user") echo "selected"; ?>>User</option>
                <option value="admin" <?php if ($role === "admin") echo "selected"; ?>>Admin</option>
            </select>
        </p>
    </fieldset>

    <p>
        <button type="submit">Login</button>
        <button type="reset">Clear</button>
    </p>
</form>

<p>Don't have an account? <a href="signUp.php">Sign up here</a></p>

</body>
</html>