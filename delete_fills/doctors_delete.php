<?php
require '../config.php';

if (!isset($_GET['id'])) {
    header('Location: ../doctors.php');
    exit;
}

$id = (int) $_GET['id'];

$sql  = "DELETE FROM dortors WHERE doctor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header('Location: ../doctors.php');
exit;
