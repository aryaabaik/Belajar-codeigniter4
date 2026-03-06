<?php

require_once 'app/Config/Constants.php';
require_once 'system/Common.php';

$config = new \Config\Database();
$db = \CodeIgniter\Database\Config::connect($config);

$query = $db->table('users')->get();
$users = $query->getResultArray();

echo "Users in database:\n";
foreach ($users as $user) {
    echo "ID: " . $user['id'] . " | Username: " . $user['username'] . " | Email: " . $user['email'] . " | Role: " . $user['role'] . " | Active: " . $user['active'] . "\n";
}
