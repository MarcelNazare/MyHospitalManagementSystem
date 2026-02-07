<!DOCTYPE html>
<html>
<head>
<title>Add Patient</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Add New Patient</h2>
<form method="POST">
<label>Full Name</label>
<input type="text" name="name" required>


<label>Age</label>
<input type="number" name="age" required>


<label>Gender</label>
<select name="gender">
<option>Male</option>
<option>Female</option>
</select>


<button type="submit">Save Patient</button>
</form>
</div>
</div>
</body>
</html>

<?php
require '../includes/auth.php';
require '../config/db.php';


if ($_POST) {
$stmt = $conn->prepare("INSERT INTO patients (full_name, age, gender) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $_POST['name'], $_POST['age'], $_POST['gender']);
$stmt->execute();
}
?>