
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];

    $_SESSION["name"] = $name;

    header("Location: page2.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Choose Your Name</title>
</head>
<body>

<h1>Enter Your Name</h1>

<form method="POST">
    <input type="text" name="name" placeholder="Enter your name" required>
    <button type="submit">Submit</button>
</form>

</body>
</html>
