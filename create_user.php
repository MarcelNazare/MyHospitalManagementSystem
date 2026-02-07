<?php
require 'config/db.php';
require 'includes/functions.php';


$name = 'Jane Nurse';
$email = 'nurse@clinic.com';
$role = 'nurse';
$plainPassword = 'password123';


$hashedPassword = encryptPassword($plainPassword);


$stmt = $conn->prepare(
"INSERT INTO users (name, email, role, password) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $name, $email, $role, $hashedPassword);
$stmt->execute();


echo 'User created with encrypted password';
?>