<?php
$host = 'localhost';
$dbname = 'backend v1 unity care clinic'; // smi dyal database dyalk mn phpMyAdmin
$username = 'root';
$password = ''; // bla password f Laragon default

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected!";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
