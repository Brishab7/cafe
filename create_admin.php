<?php
require __DIR__ . '/includes/db.php';

$username = 'admin';
$email    = 'owner@pokharacafe.com';
$password = 'PokharaAdmin@2026';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = getDB()->prepare(
    'INSERT INTO admin_users (username, email, password_hash, role) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$username, $email, $hash, 'owner']);

echo 'Admin created! Username: ' . $username . ' | Password: ' . $password . ' — Delete this file now.';