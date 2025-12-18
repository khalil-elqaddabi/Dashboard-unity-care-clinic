<?php
require '../config.php';

// 1) jib patient b id mn URL
if (!isset($_GET['id'])) {
    die('No ID');
}
$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM dortors WHERE doctor_id = :id");
$stmt->execute([':id' => $id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    die('doctor not found');
}

// 2) ila form tsift, dir UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE dortors
            SET first_name     = :first_name,
                last_name      = :last_name,
                specialization = :specialization,
                phone_number   = :phone_number,
                doctor_email   = :doctor_email
            WHERE doctor_id    = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':first_name'     => $_POST['first_name'],
        ':last_name'      => $_POST['last_name'],
        ':specialization' => $_POST['specialization'],
        ':phone_number'   => $_POST['phone_number'],
        ':doctor_email'   => $_POST['doctor_email'],
        ':id'             => $id,
    ]);

    header('Location: ../doctors.php');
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
        <a href="../doctors.php" class="text-blue-400 underline mb-4 inline-block">← Return Doctors page</a>
<h1>Edit Doctor</h1>
<form method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-12">
    <input class="p-2 rounded text-black"  name="first_name"  value="<?= htmlspecialchars($doctor['first_name']) ?>">
    <input class="p-2 rounded text-black"   name="last_name"   value="<?= htmlspecialchars($doctor['last_name']) ?>">
    <input class="p-2 rounded text-black"  name="specialization" value="<?= htmlspecialchars($doctor['specialization']) ?>">
    <input class="p-2 rounded text-black"  name="phone_number" value="<?= htmlspecialchars($doctor['phone_number']) ?>">
    <input class="p-2 rounded text-black"  name="doctor_email" value="<?= htmlspecialchars($doctor['doctor_email']) ?>">
    <button type="submit" class="bg-blue-600 px-4 py-2 rounded mt-2">Update</button>
</form>
</body>
</html>
