
<?php

// STEP 1: Database Connection

$pdo = new PDO("sqlite:" . __DIR__ . "/data.sqlite");

$pdo->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);


// STEP 2: Create Database Table

$pdo->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    body TEXT NOT NULL
)");


// STEP 3: Create Variables

$name = "";
$body = "";

$errors = [];


// STEP 4: Check Form Submission

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");

    $body = trim($_POST["body"] ?? "");


    // STEP 5: Validate Name

    if ($name === "") {

        $errors[] = "Please enter your name.";

    } elseif (strlen($name) > 50) {

        $errors[] = "Name must be under 50 characters.";

    }


    // STEP 6: Validate Message

    if ($body === "") {

        $errors[] = "Please enter your message.";

    } elseif (strlen($body) > 500) {

        $errors[] = "Message must be under 500 characters.";

    }


    // STEP 7: Save Data Using Prepared Statement

    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "INSERT INTO messages (name, body)
             VALUES (:name, :body)"
        );

        $stmt->execute([
            ":name" => $name,
            ":body" => $body
        ]);

        // Redirect after successful submission

        header("Location: guestbook.php?success=1");

        exit;

    }

}


// STEP 8: Fetch Latest Messages

$messages = $pdo->query(
    "SELECT * FROM messages ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);


// STEP 9: Escape Output Function

function e($value) {

    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Guestbook</title>

    <!-- Connect CSS File -->

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <!-- Main Heading -->

        <header>

            <h1>My Guestbook</h1>

            <p class="subtitle">
                Share your thoughts and leave us a message!
            </p>

        </header>


        <!-- Success Message -->

        <?php if (isset($_GET["success"])): ?>

            <div class="success">

                Message submitted successfully!

            </div>

        <?php endif; ?>


        <!-- Guestbook Form -->

        <section class="form-card">

            <h2>Leave a Message</h2>

            <p class="description">
                We would love to hear from you.
            </p>


            <!-- Display Validation Errors -->

            <?php if (!empty($errors)): ?>

                <div class="error-box">

                    <?php foreach ($errors as $error): ?>

                        <p class="error">
                            <?= e($error) ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <!-- Form -->

            <form method="POST" action="guestbook.php">

                <label for="name">
                    Your Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    maxlength="50"
                    value="<?= e($name) ?>"
                >


                <label for="body">
                    Your Message
                </label>

                <textarea
                    id="body"
                    name="body"
                    placeholder="Write your message here..."
                    maxlength="500"
                ><?= e($body) ?></textarea>


                <button type="submit">
                    Submit Message
                </button>

            </form>

        </section>


        <!-- Latest Messages Section -->

        <section class="messages-section">

            <h2>Latest Messages</h2>

            <p class="description">
                Messages shared by our visitors.
            </p>


            <?php if (empty($messages)): ?>

                <div class="empty-message">

                    No messages yet. Be the first to leave a message!

                </div>

            <?php else: ?>

                <?php foreach ($messages as $message): ?>

                    <div class="message-card">

                        <h3>
                            <?= e($message["name"]) ?>
                        </h3>

                        <p>
                            <?= nl2br(e($message["body"])) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>


        <!-- Footer -->

        <footer>

            <p>© 2026 My Guestbook. All rights reserved.</p>

        </footer>

    </div>

</body>

</html>
