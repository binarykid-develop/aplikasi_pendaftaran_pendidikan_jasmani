<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNilaiJasmaniABToPenilaian extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('nilai_jasmani_a_jasmani_b', 'penilaian')) {
            $this->forge->addColumn('penilaian', [
                'nilai_jasmani_a_jasmani_b' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'null'       => true,
                    'after'      => 'nilai_jasmani_b',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('nilai_jasmani_a_jasmani_b', 'penilaian')) {
            $this->forge->dropColumn('penilaian', 'nilai_jasmani_a_jasmani_b');
        }
    }
}
