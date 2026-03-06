<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'foto' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'default' => 'default.png',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'foto');
    }
}
