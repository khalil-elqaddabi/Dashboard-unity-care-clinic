<?php
$host = 'localhost';
$dbname = 'backend v1 unity care clinic'; 
$username = 'root';
$password = ''; 

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("connection failed : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>