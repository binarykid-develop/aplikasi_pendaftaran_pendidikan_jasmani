<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHealthAndGuardianFields extends Migration
{
    public function up()
    {
        $this->addFieldIfMissing('pendaftaran', 'no_telepon_wali_murid', [
            'type'       => 'VARCHAR',
            'constraint' => '20',
            'null'       => true,
            'after'      => 'no_telepon',
        ]);

        $this->addFieldIfMissing('pendaftaran', 'catatan_riwayat_penyakit', [
            'type' => 'TEXT',
            'null' => true,
            'after' => 'alamat',
        ]);

        $this->addFieldIfMissing('peserta', 'no_telepon_wali_murid', [
            'type'       => 'VARCHAR',
            'constraint' => '20',
            'null'       => true,
            'after'      => 'no_telepon',
        ]);

        $this->addFieldIfMissing('peserta', 'catatan_riwayat_penyakit', [
            'type' => 'TEXT',
            'null' => true,
            'after' => 'alamat',
        ]);
    }

    public function down()
    {
        $this->dropFieldIfExists('peserta', 'catatan_riwayat_penyakit');
        $this->dropFieldIfExists('peserta', 'no_telepon_wali_murid');
        $this->dropFieldIfExists('pendaftaran', 'catatan_riwayat_penyakit');
        $this->dropFieldIfExists('pendaftaran', 'no_telepon_wali_murid');
    }

    private function addFieldIfMissing(string $table, string $field, array $definition): void
    {
        if ($this->db->fieldExists($field, $table)) {
            return;
        }

        $this->forge->addColumn($table, [
            $field => $definition,
        ]);
    }

    private function dropFieldIfExists(string $table, string $field): void
    {
        if (! $this->db->fieldExists($field, $table)) {
            return;
        }

        $this->forge->dropColumn($table, $field);
    }
}
