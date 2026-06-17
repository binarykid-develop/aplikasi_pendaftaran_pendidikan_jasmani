<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLokasiToPendaftaran extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('lokasi', 'pendaftaran')) {
            return;
        }

        $fields = [
            'lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'alamat'
            ],
        ];
        
        $this->forge->addColumn('pendaftaran', $fields);
    }

    public function down()
    {
        if (! $this->db->fieldExists('lokasi', 'pendaftaran')) {
            return;
        }

        $this->forge->dropColumn('pendaftaran', 'lokasi');
    }
}
