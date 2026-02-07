<?php
session_start();
require 'config/db.php';
require 'includes/functions.php';


$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = $_POST['email'];
$password = $_POST['password'];


$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();


if ($user && verifyPassword($password, $user['password'])) {
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
header("Location: {$user['role']}/dashboard.php");
exit;
} else {
$error = 'Invalid login credentials';
}
}
?>