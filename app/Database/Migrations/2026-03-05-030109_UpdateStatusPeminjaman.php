<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateStatusPeminjaman extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('peminjaman', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['diajukan', 'dipinjam', 'dikembalikan', 'ditolak'],
                'default' => 'diajukan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('peminjaman', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['dipinjam', 'dikembalikan'],
                'default' => 'dipinjam',
            ],
        ]);
    }
}
