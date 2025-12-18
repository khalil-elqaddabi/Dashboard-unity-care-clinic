<?php
require '../config.php';

// 1) jib patient b id mn URL
if (!isset($_GET['id'])) {
    die('No ID');
}
$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = :id");
$stmt->execute([':id' => $id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    die('Patient not found');
}

// 2) ila form tsift, dir UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE patients
            SET first_name = :first_name,
                last_name  = :last_name,
                phone_number = :phone_number,
                patient_email = :patient_email,
                adress = :adress
            WHERE patient_id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':first_name'   => $_POST['first_name'],
        ':last_name'    => $_POST['last_name'],
        ':phone_number' => $_POST['phone_number'],
        ':patient_email'=> $_POST['patient_email'],
        ':adress'       => $_POST['adress'],
        ':id'           => $id,
    ]);

    header('Location: ../patients.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient</title>
</head>
<body>
    <a href="../patients.php" style="color : blue"><-- Return patients page</a>
<h1>Edit Patient</h1>
<form method="post">
    <input name="first_name"  value="<?= htmlspecialchars($patient['first_name']) ?>">
    <input name="last_name"   value="<?= htmlspecialchars($patient['last_name']) ?>">
    <input name="phone_number" value="<?= htmlspecialchars($patient['phone_number']) ?>">
    <input name="patient_email" value="<?= htmlspecialchars($patient['patient_email']) ?>">
    <input name="adress" value="<?= htmlspecialchars($patient['adress']) ?>">
    <button type="submit">Update</button>
</form>
</body>
</html>
