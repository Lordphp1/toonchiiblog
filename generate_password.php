<?php
// Quick script to generate password hash
// Run: php generate_password.php
$password = 'admin123';
echo "Password: " . $password . "\n";
echo "Hash: " . password_hash($password, PASSWORD_DEFAULT) . "\n";

