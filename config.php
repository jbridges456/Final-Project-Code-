<?php
// Database settings for AbilityConnect.
// Change these values to match your local PHP/MySQL setup.
$host = "localhost";
$dbname = "abilityconnect";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $error) {
    // The homepage can still show sample posts if the database is not ready.
    $pdo = null;
}
?>