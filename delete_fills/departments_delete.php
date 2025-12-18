<?php
require '../config.php';

if (!isset($_GET['id'])) {
    header('Location: ../departments.php');
    exit;
}

$id = (int) $_GET['id'];

$sql  = "DELETE FROM departments WHERE department_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header('Location: ../departments.php');
exit;
