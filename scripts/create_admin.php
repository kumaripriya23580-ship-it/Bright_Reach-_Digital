<?php
// Run from terminal: php scripts/create_admin.php admin "A-Strong-Password"
// Delete this script after creating your admin account.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Run this script from the command line."); }
if ($argc < 3) { exit("Usage: php scripts/create_admin.php <username> <password>\n"); }
$username = trim($argv[1]);
$password = $argv[2];
if ($username === '' || strlen($password) < 12) { exit("Username required; password must be at least 12 characters.\n"); }
require __DIR__ . '/../config/database.php';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO admins (username,password_hash) VALUES (:username,:hash)');
$stmt->execute([':username'=>$username, ':hash'=>$hash]);
echo "Admin created successfully. Delete scripts/create_admin.php before deployment.\n";
