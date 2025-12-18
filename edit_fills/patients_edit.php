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
      <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-900 text-white p-8">
        <a href="../patients.php" class="text-blue-400 underline mb-4 inline-block">← Return patients page</a>
<h1>Edit Patient</h1>
<form method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-12">
    <input class="p-2 rounded text-black"  name="first_name"  value="<?= htmlspecialchars($patient['first_name']) ?>">
    <input class="p-2 rounded text-black"   name="last_name"   value="<?= htmlspecialchars($patient['last_name']) ?>">
    <input class="p-2 rounded text-black"  name="phone_number" value="<?= htmlspecialchars($patient['phone_number']) ?>">
    <input class="p-2 rounded text-black"  name="patient_email" value="<?= htmlspecialchars($patient['patient_email']) ?>">
    <input class="p-2 rounded text-black"  name="adress" value="<?= htmlspecialchars($patient['adress']) ?>">
    <button type="submit" class="bg-blue-600 px-4 py-2 rounded mt-2">Update</button>
</form>
</body>
</html>
