
<?php
session_start();

if (!isset($_SESSION["name"])) {
    header("Location: page1.php");
    exit();
}

$name = $_SESSION["name"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome Page</title>
</head>
<body>

    <h1>Welcome <?php echo htmlspecialchars($name); ?>!</h1>

    <h2>Your session is working successfully.</h2>

    <p>Your name is saved using PHP Session.</p>

    <a href="counter.php">Go to Page Counter</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>
