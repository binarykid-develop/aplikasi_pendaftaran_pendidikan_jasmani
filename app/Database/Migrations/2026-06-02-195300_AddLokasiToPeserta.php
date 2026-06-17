<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLokasiToPeserta extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('lokasi', 'peserta')) {
            return;
        }

        $this->forge->addColumn('peserta', [
            'lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'alamat',
            ],
        ]);
    }

    public function down()
    {
        if (! $this->db->fieldExists('lokasi', 'peserta')) {
            return;
        }

        $this->forge->dropColumn('peserta', 'lokasi');
    }
}
