<?php
require '../config.php';

if (!isset($_GET['id'])) {
    die('No ID');
}
$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM departments WHERE department_id = :id");
$stmt->execute([':id' => $id]);
$dp = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dp) {
    die('department not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE departments
            SET departmemt_name    = :departmemt_name,
                location      = :location
            WHERE department_id    = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':departmemt_name'     => $_POST['departmemt_name'],
        ':location'      => $_POST['location'],
        ':id'             => $id,
    ]);

    header('Location: ../departments.php');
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
        <a href="../departments.php" class="text-blue-400 underline mb-4 inline-block">← Return Doctors page</a>
<h1>Edit Departement</h1>
<form method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-12">
    <input class="p-2 rounded text-black"  name="departmemt_name"  value="<?= htmlspecialchars($dp['departmemt_name']) ?>">
    <input class="p-2 rounded text-black"   name="location"   value="<?= htmlspecialchars($dp['location']) ?>">
    <button type="submit" class="bg-blue-600 px-4 py-2 rounded mt-2">Update</button>
</form>
</body>
</html>
