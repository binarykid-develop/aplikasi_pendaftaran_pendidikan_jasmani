<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDiskonVoucherToPaket extends Migration
{
    public function up()
    {
        $fields = [
            'diskon' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => 0,
                'after'      => 'harga',
            ],
            'kode_voucher' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'diskon',
            ],
        ];
        
        $this->forge->addColumn('paket', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('paket', ['diskon', 'kode_voucher']);
    }
}
