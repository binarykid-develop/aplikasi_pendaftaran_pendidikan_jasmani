<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenilaianTable extends Migration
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
            'bulan' => [
                'type'       => 'INT',
                'constraint' => 2,
                'comment'    => 'Bulan penilaian (1-12)',
            ],
            'tahun' => [
                'type'       => 'INT',
                'constraint' => 4,
                'comment'    => 'Tahun penilaian',
            ],
            // Aspek Penilaian
            'nilai_fisik' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Penilaian kemampuan fisik (0-100)',
            ],
            'nilai_teknik' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Penilaian teknik (0-100)',
            ],
            'nilai_kedisiplinan' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Penilaian kedisiplinan (0-100)',
            ],
            'nilai_kerjasama' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Penilaian kerjasama tim (0-100)',
            ],
            'nilai_sikap' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Penilaian sikap (0-100)',
            ],
            'nilai_rata_rata' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai rata-rata',
            ],
            'grade' => [
                'type'       => 'VARCHAR',
                'constraint' => '2',
                'null'       => true,
                'comment'    => 'Grade (A, B, C, D, E)',
            ],
            'catatan_instruktur' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'Catatan dan komentar instruktur',
            ],
            'lampiran_modul' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'comment'    => 'File modul penilaian',
            ],
            'dinilai_oleh' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'comment'    => 'ID instruktur yang menilai',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['draft', 'final'],
                'default'    => 'draft',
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
        $this->forge->addForeignKey('dinilai_oleh', 'instruktur', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addUniqueKey(['kelas_peserta_id', 'bulan', 'tahun'], 'unique_penilaian_bulanan');
        $this->forge->createTable('penilaian');
    }

    public function down()
    {
        $this->forge->dropTable('penilaian');
    }
}
