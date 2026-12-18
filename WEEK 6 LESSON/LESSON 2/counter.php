
<?php
session_start();

if (!isset($_SESSION["count"])) {

    $_SESSION["count"] = 1;

} else {

    $_SESSION["count"]++;

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Page Counter</title>
</head>
<body>

    <h1>PHP Session Page Counter</h1>

    <h2>
        You visited this page
        <?php echo $_SESSION["count"]; ?>
        times.
    </h2>

    <a href="counter.php">Refresh Counter</a>

    <br><br>

    <a href="page2.php">Back to Welcome Page</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>
