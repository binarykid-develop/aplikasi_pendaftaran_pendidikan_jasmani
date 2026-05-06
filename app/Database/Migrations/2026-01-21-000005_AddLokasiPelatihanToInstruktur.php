<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLokasiPelatihanToInstruktur extends Migration
{
    public function up()
    {
        $fields = [
            'lokasi_pelatihan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'spesialisasi',
                'comment'    => 'Lokasi/domisili pelatihan instruktur (misal: Palembang, Jakarta, dll)'
            ]
        ];
        
        $this->forge->addColumn('instruktur', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('instruktur', 'lokasi_pelatihan');
    }
}
