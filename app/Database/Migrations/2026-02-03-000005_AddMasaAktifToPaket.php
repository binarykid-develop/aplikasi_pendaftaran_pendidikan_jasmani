<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMasaAktifToPaket extends Migration
{
    public function up()
    {
        $this->forge->addColumn('paket', [
            'tanggal_mulai' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'lokasi',
            ],
            'tanggal_selesai' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'tanggal_mulai',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('paket', ['tanggal_mulai', 'tanggal_selesai']);
    }
}
