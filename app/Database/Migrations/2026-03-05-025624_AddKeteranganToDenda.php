<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKeteranganToDenda extends Migration
{
    public function up()
    {
        $this->forge->addColumn('denda', [
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'status_bayar'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('denda', 'keterangan');
    }
}
