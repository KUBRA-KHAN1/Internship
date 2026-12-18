
<?php

$name = "";
$email = "";
$message = "";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Validate name
    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email.";
    }

    // Validate message
    if ($message === "") {
        $errors["message"] = "Please enter your message.";
    }

    // Success message
    if (empty($errors)) {
        $success = "Your form was submitted successfully!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Safe PHP Form</title>
</head>

<body>

    <h1>Contact Us</h1>

    <?php if ($success !== ""): ?>
        <p><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <form method="post">

        <label>Name:</label><br>

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($name) ?>"
        >

        <p><?= htmlspecialchars($errors["name"] ?? "") ?></p>

        <label>Email:</label><br>

        <input
            type="text"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
        >

        <p><?= htmlspecialchars($errors["email"] ?? "") ?></p>

        <label>Message:</label><br>

        <textarea name="message"><?= htmlspecialchars($message) ?></textarea>

        <p><?= htmlspecialchars($errors["message"] ?? "") ?></p>

        <button type="submit">Send</button>

    </form>

</body>
</html>
