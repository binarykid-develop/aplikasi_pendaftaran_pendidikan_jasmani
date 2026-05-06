<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAbsensiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kelas_peserta_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'comment'    => 'Relasi ke kelas_peserta',
            ],
            'tanggal_absensi' => [
                'type' => 'DATE',
            ],
            'waktu_absensi' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'status_kehadiran' => [
                'type'       => 'ENUM',
                'constraint' => ['hadir', 'izin', 'sakit', 'alpha'],
                'default'    => 'hadir',
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Catatan keterangan absensi',
            ],
            'lampiran' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'comment'    => 'File lampiran (surat izin, dll)',
            ],
            'dicatat_oleh' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'comment'    => 'ID instruktur yang mencatat',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kelas_peserta_id', 'kelas_peserta', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('dicatat_oleh', 'instruktur', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addUniqueKey(['kelas_peserta_id', 'tanggal_absensi'], 'unique_absensi_harian');
        $this->forge->createTable('absensi');
    }

    public function down()
    {
        $this->forge->dropTable('absensi');
    }
}
