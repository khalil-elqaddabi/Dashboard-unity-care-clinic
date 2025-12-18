<?php
require 'config.php';

// CREATE doctor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $specialization = $_POST['specialization'];
    $phone_number = $_POST['phone_number'];
    $doctor_email = $_POST['doctor_email'];
    $departmemt_id = $_POST['departmemt_id'];

    $sql = "INSERT INTO dortors (
                first_name, last_name, specialization,
                phone_number, doctor_email, departmemt_id
            )
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssi",
        $first_name,
        $last_name,
        $specialization,
        $phone_number,
        $doctor_email,
        $departmemt_id
    );
    $stmt->execute();
    $stmt->close();

    header('Location: doctors.php');
    exit;
}

// READ doctors + department name
$doctors = [];
$sql = "SELECT d.*, dept.departmemt_name, dept.location
        FROM dortors AS d
        LEFT JOIN departments AS dept
            ON d.departmemt_id = dept.department_id
        ORDER BY d.doctor_id DESC";

$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $doctors[] = $row;
}
$result->free();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Doctors CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white p-8">
    <a href="index.php" class="text-blue-400 underline mb-4 inline-block">← Back to Dashboard</a>

    <h1 class="text-2xl font-bold mb-4">Add Doctor</h1>

    <!-- FORM CREATE DOCTOR -->
    <form method="post" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <input name="first_name" placeholder="First name" class="p-2 rounded text-black" required>

        <input name="last_name" placeholder="Last name" class="p-2 rounded text-black" required>

        <input name="specialization" placeholder="Specialization" class="p-2 rounded text-black" required>

        <input name="phone_number" placeholder="Phone number" class="p-2 rounded text-black" required>

        <input name="doctor_email" placeholder="Email" class="p-2 rounded text-black" required>

        <input name="departmemt_id" placeholder="Department ID" class="p-2 rounded text-black" required>

        <button type="submit" name="create" class="bg-blue-600 px-4 py-2 rounded mt-2">Save Doctor</button>
    </form>

    <!-- TABLE DOCTORS -->
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-700">
                <th class="py-2 text-left">ID</th>
                <th class="py-2 text-left">Name</th>
                <th class="py-2 text-left">Specialization</th>
                <th class="py-2 text-left">Department</th>
                <th class="py-2 text-left">Location</th>
                <th class="py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($doctors as $d): ?>
                <tr class="border-b border-gray-800">
                    <td class="py-2"><?= htmlspecialchars($d['doctor_id']) ?></td>
                    <td class="py-2">
                        <?= htmlspecialchars($d['first_name'] . ' ' . $d['last_name']) ?>
                    </td>
                    <td class="py-2"><?= htmlspecialchars($d['specialization']) ?></td>
                    <td class="py-2"><?= htmlspecialchars($d['departmemt_name'] ?? '-') ?></td>
                    <td class="py-2"><?= htmlspecialchars($d['location'] ?? '-') ?></td>
                    <td class="py-2">
                        <a href="edit_fills/doctors_edit.php?id=<?= $d['doctor_id'] ?>"
                            class="text-yellow-400 mr-2">Edit</a>
                        <a href="delete_fills/doctors_delete.php?id=<?= $d['doctor_id'] ?>"
                            onclick="return confirm('Delete this doctor?')" class="text-red-400">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>