<?php
require '../config.php';

if (!isset($_GET['id'])) {
    header('Location: ../patients.php');
    exit;
}

$id = (int) $_GET['id'];

$sql  = "DELETE FROM patients WHERE patient_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header('Location: ../patients.php');
exit;
