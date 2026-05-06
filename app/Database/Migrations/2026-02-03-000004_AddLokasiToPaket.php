<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLokasiToPaket extends Migration
{
    public function up()
    {
        $this->forge->addColumn('paket', [
            'lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'nama_paket',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('paket', 'lokasi');
    }
}
