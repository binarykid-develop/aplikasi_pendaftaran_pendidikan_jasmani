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
            'jenis_evaluasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'comment'    => 'Template evaluasi dari master Excel',
            ],
            'lari_12_menit' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'comment'    => 'Jasmani A - Lari 12 menit',
            ],
            'nilai_lari_12_menit' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai lari 12 menit',
            ],
            'pull_up_chinning' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'comment'    => 'Jasmani B - Pull up atau chinning',
            ],
            'nilai_pull_up_chinning' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai pull up atau chinning',
            ],
            'sit_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'comment'    => 'Jasmani B - Sit up',
            ],
            'nilai_sit_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai sit up',
            ],
            'push_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'comment'    => 'Jasmani B - Push up',
            ],
            'nilai_push_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai push up',
            ],
            'shuttle_run' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'comment'    => 'Jasmani B - Shuttle run',
            ],
            'nilai_shuttle_run' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai shuttle run',
            ],
            'nilai_b' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai B',
            ],
            'hasil_a_b' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Hasil A+B:2',
            ],
            'renang_25m' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'comment'    => 'Jasmani C - Renang 25m',
            ],
            'nilai_renang_25m' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai renang 25m',
            ],
            'nilai_akhir' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'comment'    => 'Nilai akhir',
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
            'lampiran' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'comment'    => 'File lampiran penilaian',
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
