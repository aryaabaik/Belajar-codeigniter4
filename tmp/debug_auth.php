<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
require 'system/Test/Bootstrap.php';

$db = \Config\Database::connect();
$user = $db->table('users')->where('username', 'admin')->get()->getRow();

if ($user) {
    echo "User: " . $user->username . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Hash: " . $user->password_hash . "\n";
    echo "Password 'password' verify: " . (password_verify('password', $user->password_hash) ? 'OK' : 'FAIL') . "\n";
} else {
    echo "User 'admin' not found in database.\n";
}
