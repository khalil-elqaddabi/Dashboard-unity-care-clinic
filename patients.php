<?php
require 'config.php';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $first_name    = $_POST['first_name'];
    $last_name     = $_POST['last_name'];
    $gender        = $_POST['gender'];
    $dob           = $_POST['date_of_birth'];
    $phone         = $_POST['phone_number'];
    $email         = $_POST['patient_email'];
    $adress        = $_POST['adress'];

    $sql = "INSERT INTO patients
            (first_name, last_name, gender, date_of_birth, phone_number, patient_email, adress)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss",
        $first_name,
        $last_name,
        $gender,
        $dob,
        $phone,
        $email,
        $adress
    );
    $stmt->execute();
    $stmt->close();

    header('Location: patients.php');
    exit;
}

// READ
$patients = [];
$result = $conn->query("SELECT * FROM patients ORDER BY patient_id DESC");
while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}
$result->free();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patients CRUD</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-8">
  <a href="index.php" class="text-blue-400 underline mb-4 inline-block">← Back to Dashboard</a>

  <!-- Form CREATE -->
  <h1 class="text-2xl font-bold mb-4">Add Patient</h1>
  <form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <input name="first_name"  placeholder="First name"  class="p-2 rounded text-black" required>
    <input name="last_name"   placeholder="Last name"   class="p-2 rounded text-black" required>
    <input name="gender"      placeholder="Gender"      class="p-2 rounded text-black" required>
    <input type="date" name="date_of_birth" class="p-2 rounded text-black" required>
    <input name="phone_number"  placeholder="Phone"     class="p-2 rounded text-black" required>
    <input name="patient_email" placeholder="Email"     class="p-2 rounded text-black" required>
    <input name="adress"        placeholder="Address"   class="p-2 rounded text-black" required>
    <button type="submit" name="create"
            class="bg-blue-600 px-4 py-2 rounded mt-2">Save</button>
  </form>

  <!-- Table READ -->
  <table class="w-full text-sm">
    <thead>
      <tr class="border-b border-gray-700">
        <th class="py-2 text-left">ID</th>
        <th class="py-2 text-left">Full Name</th>
        <th class="py-2 text-left">Phone</th>
        <th class="py-2 text-left">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($patients as $p): ?>
      <tr class="border-b border-gray-800">
        <td class="py-2"><?= htmlspecialchars($p['patient_id']) ?></td>
        <td class="py-2">
          <?= htmlspecialchars($p['first_name'].' '.$p['last_name']) ?>
        </td>
        <td class="py-2"><?= htmlspecialchars($p['phone_number']) ?></td>
        <td class="py-2">
          <a href="edit_fills/patients_edit.php?id=<?= $p['patient_id'] ?>" class="text-yellow-400 mr-2">Edit</a>
          <a href="delete_fills/patients_delete.php?id=<?= $p['patient_id'] ?>"
             onclick="return confirm('Delete?')" class="text-red-400">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
