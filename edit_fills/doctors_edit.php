<?php
require '../config.php';

if (!isset($_GET['id'])) {
    die('No ID');
}
$id = (int) $_GET['id'];

// SELECT doctor by id
$sql  = "SELECT * FROM dortors WHERE doctor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$stmt->close();

if (!$doctor) {
    die('doctor not found');
}

// UPDATE on form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name     = $_POST['first_name'];
    $last_name      = $_POST['last_name'];
    $specialization = $_POST['specialization'];
    $phone_number   = $_POST['phone_number'];
    $doctor_email   = $_POST['doctor_email'];

    $sql = "UPDATE dortors
            SET first_name     = ?,
                last_name      = ?,
                specialization = ?,
                phone_number   = ?,
                doctor_email   = ?
            WHERE doctor_id    = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi",
        $first_name,
        $last_name,
        $specialization,
        $phone_number,
        $doctor_email,
        $id
    );
    $stmt->execute();
    $stmt->close();

    header('Location: ../doctors.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Doctor</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-8">
    <a href="../doctors.php" class="text-blue-400 underline mb-4 inline-block">
        ← Return Doctors page
    </a>
    <h1>Edit Doctor</h1>
    <form method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-12">
        <input class="p-2 rounded text-black" name="first_name"
               value="<?= htmlspecialchars($doctor['first_name']) ?>">
        <input class="p-2 rounded text-black" name="last_name"
               value="<?= htmlspecialchars($doctor['last_name']) ?>">
        <input class="p-2 rounded text-black" name="specialization"
               value="<?= htmlspecialchars($doctor['specialization']) ?>">
        <input class="p-2 rounded text-black" name="phone_number"
               value="<?= htmlspecialchars($doctor['phone_number']) ?>">
        <input class="p-2 rounded text-black" name="doctor_email"
               value="<?= htmlspecialchars($doctor['doctor_email']) ?>">
        <button type="submit" class="bg-blue-600 px-4 py-2 rounded mt-2">Update</button>
    </form>
</body>
</html>
