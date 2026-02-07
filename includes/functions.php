<?php
// Hash ("encrypt") a password before storing it in the database
function encryptPassword($plainPassword) {
return password_hash($plainPassword, PASSWORD_DEFAULT);
}


// Verify a password during login
function verifyPassword($plainPassword, $hashedPassword) {
return password_verify($plainPassword, $hashedPassword);
}
?>
