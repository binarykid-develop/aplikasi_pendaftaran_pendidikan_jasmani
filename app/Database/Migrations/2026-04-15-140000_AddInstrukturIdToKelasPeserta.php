<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddInstrukturIdToKelasPeserta extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('instruktur_id', 'kelas_peserta')) {
            return;
        }

        $fields = [
            'instruktur_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'jadwal_id',
                'comment'    => 'Instruktur yang mengadopsi peserta ini'
            ],
        ];
        
        $this->forge->addColumn('kelas_peserta', $fields);
        
        // Add foreign key
        $this->forge->addForeignKey('instruktur_id', 'instruktur', 'id', 'CASCADE', 'CASCADE', '', 'kelas_peserta');
    }

    public function down()
    {
        if (! $this->db->fieldExists('instruktur_id', 'kelas_peserta')) {
            return;
        }

        $this->forge->dropForeignKey('kelas_peserta', 'kelas_peserta_instruktur_id_foreign');
        $this->forge->dropColumn('kelas_peserta', 'instruktur_id');
    }
}
