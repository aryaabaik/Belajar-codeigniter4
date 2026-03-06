<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use Myth\Auth\Entities\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Matikan foreign key sementara agar bisa membersihkan data
        $db->simpleQuery('SET FOREIGN_KEY_CHECKS=0');
        $db->table('users')->truncate();
        // Bersihkan juga tabel auth_groups_users jika ada, tapi kita fokus ke kolom 'role' kustom
        if ($db->tableExists('auth_groups_users')) {
            $db->table('auth_groups_users')->truncate();
        }
        $db->simpleQuery('SET FOREIGN_KEY_CHECKS=1');

        $userModel = new UserModel();

        $users = [
            [
                'username' => 'admin',
                'email'    => 'admin@example.com',
                'password' => 'password',
                'role'     => 'admin',
            ],
            [
                'username' => 'petugas',
                'email'    => 'petugas@example.com',
                'password' => 'password',
                'role'     => 'petugas',
            ],
            [
                'username' => 'anggota',
                'email'    => 'anggota@example.com',
                'password' => 'password',
                'role'     => 'anggota',
            ],
            [
                'username' => 'ayayoy',
                'email'    => 'ayayoy@gmail.com',
                'password' => 'password',
                'role'     => 'admin',
            ],
        ];

        foreach ($users as $data) {
            $user = new User();
            $user->username = $data['username'];
            $user->email    = $data['email'];
            $user->active   = 1;
            $user->role     = $data['role']; // Kita gunakan kolom 'role' kustom kita
            $user->setPassword($data['password']); // Method Myth/Auth untuk hash password

            $userModel->save($user);
        }
    }
}