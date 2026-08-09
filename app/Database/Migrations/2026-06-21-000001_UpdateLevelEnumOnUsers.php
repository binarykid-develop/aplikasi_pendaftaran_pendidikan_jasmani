<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateLevelEnumOnUsers extends Migration
{
    public function up()
    {
        $fields = [
            'level' => [
                'type'       => 'ENUM',
                'constraint' => ['owner', 'admin_pusat', 'admin_cabang', 'user'],
                'null'       => false,
            ],
        ];

        $this->forge->modifyColumn('users', $fields);
    }

    public function down()
    {
        $fields = [
            'level' => [
                'type'       => 'ENUM',
                'constraint' => ['user', 'admin'],
                'null'       => false,
            ],
        ];

        $this->forge->modifyColumn('users', $fields);
    }
}
