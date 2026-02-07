<!DOCTYPE html>
<html>
<head>
<title>Add Visit</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Record Patient Visit</h2>
<form method="POST">
<input type="hidden" name="patient_id" value="<?php echo $_GET['id']; ?>">


<label>Weight (kg)</label>
<input type="number" step="0.01" name="weight" required>


<label>Blood Pressure</label>
<input type="text" name="bp" required>


<label>Status</label>
<input type="text" name="status">


<button type="submit">Append Visit</button>
</form>
</div>
</div>
</body>
</html>

<?php
require '../includes/auth.php';
require '../config/db.php';


$stmt = $conn->prepare("INSERT INTO visits (patient_id, weight, blood_pressure, status, nurse_id, visit_date)
VALUES (?, ?, ?, ?, ?, ?)");


$stmt->bind_param(
"idssis",
$_POST['patient_id'],
$_POST['weight'],
$_POST['bp'],
$_POST['status'],
$_SESSION['user_id'],
date('Y-m-d')
);


$stmt->execute();
?>