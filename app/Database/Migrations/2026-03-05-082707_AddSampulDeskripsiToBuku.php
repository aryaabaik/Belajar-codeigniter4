<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSampulDeskripsiToBuku extends Migration
{
    public function up()
    {
        $fields = [
            'sampul' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'judul'
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'sampul'
            ],
        ];
        $this->forge->addColumn('buku', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('buku', ['sampul', 'deskripsi']);
    }
}
