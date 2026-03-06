<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProsesKembaliStatus extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('peminjaman', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['diajukan', 'dipinjam', 'dikembalikan', 'ditolak', 'diajukan_kembali'],
                'default' => 'diajukan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('peminjaman', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['diajukan', 'dipinjam', 'dikembalikan', 'ditolak'],
                'default' => 'diajukan',
            ],
        ]);
    }
}
