<?php
$host = 'localhost';
$dbname = 'grocery_store_db';
$username = 'root'; // Change if you have different credentials
$password = ''; // Change if you have a password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>