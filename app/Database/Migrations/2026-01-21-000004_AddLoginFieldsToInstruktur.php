<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLoginFieldsToInstruktur extends Migration
{
    public function up()
    {
        $fields = [
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'unique'     => true,
                'after'      => 'email',
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'username',
            ],
            'pengalaman' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'spesialisasi',
            ],
        ];
        
        $this->forge->addColumn('instruktur', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('instruktur', ['username', 'password', 'pengalaman']);
    }
}
