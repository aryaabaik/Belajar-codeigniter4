<?php
require 'vendor/autoload.php';
// We need to define some constants that app/Config/Database.php might use
define('app', 'app');
$config = new \Config\Database();
$db = \CodeIgniter\Database\Config::connect($config);

$user = $db->table('users')->where('username', 'admin')->get()->getRow();

if ($user) {
    echo "User: " . $user->username . "\n";
    echo "Hash: " . $user->password_hash . "\n";
    echo "Verify 'password': " . (password_verify('password', $user->password_hash) ? 'OK' : 'FAIL') . "\n";
} else {
    echo "Admin user not found.\n";
}
