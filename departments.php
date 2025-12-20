<?php
require 'config.php';

// CREATE department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $departmemt_name = $_POST['departmemt_name'];
    $location = $_POST['location'];

    $sql = "INSERT INTO departments (departmemt_name, location)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $departmemt_name, $location);
    $stmt->execute();
    $stmt->close();

    header('Location: departments.php');
    exit;
}

// READ departments
$departments = [];
$sql = "SELECT * FROM departments ORDER BY department_id ASC";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $departments[] = $row;
}
$result->free();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Departments CRUD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white p-8">
    <a href="index.php" class="text-blue-400 underline mb-4 inline-block">← Back to Dashboard</a>

    <h1 class="text-2xl font-bold mb-4">Add Department</h1>

    <!-- FORM CREATE DEPARTMENT -->
    <form method="post">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <input name="departmemt_name" placeholder="Department name" class="p-2 rounded text-black" required>

            <input name="location" placeholder="Location" class="p-2 rounded text-black" required>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-1 gap-4 mb-8">
            <button type="submit" name="create" class="bg-blue-600 px-4 py-2 rounded mt-2">
                Save Department
            </button>
        </div>
    </form>

    <!-- TABLE DEPARTMENTS -->
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-700">
                <th class="py-2 text-left">ID</th>
                <th class="py-2 text-left">Name</th>
                <th class="py-2 text-left">Location</th>
                <th class="py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departments as $dep): ?>
                <tr class="border-b border-gray-800">
                    <td class="py-2"><?= htmlspecialchars($dep['department_id']) ?></td>
                    <td class="py-2"><?= htmlspecialchars($dep['departmemt_name']) ?></td>
                    <td class="py-2"><?= htmlspecialchars($dep['location']) ?></td>
                    <td class="py-2">
                        <a href="edit_fills/departments_edit.php?id=<?= $dep['department_id'] ?>"
                            class="text-yellow-400 mr-2">Edit</a>
                        <a href="delete_fills/departments_delete.php?id=<?= $dep['department_id'] ?>"
                            onclick="return confirm('Delete this department?')" class="text-red-400">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>