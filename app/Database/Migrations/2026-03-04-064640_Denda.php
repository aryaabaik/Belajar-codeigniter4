<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Denda extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'peminjaman_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'jumlah_denda' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'status_bayar' => [
                'type' => 'ENUM',
                'constraint' => ['belum_lunas', 'lunas'],
                'default' => 'belum_lunas',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('denda', true);
    }

    public function down()
    {
        $this->forge->dropTable('denda');
    }
}
