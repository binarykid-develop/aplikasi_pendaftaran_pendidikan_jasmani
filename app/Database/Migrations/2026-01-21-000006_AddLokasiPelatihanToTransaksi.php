<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLokasiPelatihanToTransaksi extends Migration
{
    public function up()
    {
        $fields = [
            'lokasi_pelatihan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'paket_id',
                'comment'    => 'Lokasi pelatihan yang dipilih peserta untuk auto-assign ke instruktur'
            ]
        ];
        
        $this->forge->addColumn('transaksi', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi', 'lokasi_pelatihan');
    }
}
