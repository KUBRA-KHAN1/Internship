
<?php

// Step 1: Database connection
$pdo = new PDO("sqlite:" . __DIR__ . "/data.sqlite");

// Step 2: Create table
$pdo->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY,
    name TEXT,
    body TEXT
)");

// Step 3: Sample data
$name = "Ali";
$body = "Hello World";

// Step 4: Prepare INSERT query
$stmt = $pdo->prepare(
    "INSERT INTO messages (name, body) VALUES (?, ?)"
);

// Step 5: Execute query
$stmt->execute([$name, $body]);

// Step 6: Read and display records
foreach ($pdo->query("SELECT * FROM messages ORDER BY id DESC") as $row) {

    echo htmlspecialchars($row["name"]) . ": ";
    echo htmlspecialchars($row["body"]) . "<br>";

}

?>
