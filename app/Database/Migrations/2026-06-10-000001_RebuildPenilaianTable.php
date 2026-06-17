<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RebuildPenilaianTable extends Migration
{
    public function up()
    {
        // Tabel penilaian kosong; aman untuk dibangun ulang sesuai spesifikasi
        // penilaian_bulanan.md (struktur gender-aware + rumus otomatis).
        $this->forge->dropTable('penilaian', true);

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kelas_peserta_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'bulan'             => ['type' => 'TINYINT', 'constraint' => 2],
            'tahun'             => ['type' => 'SMALLINT', 'constraint' => 4],

            // Lari 12 menit (jumlah meter) — dihitung tapi tidak masuk nilai_akhir
            'lari'              => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'nilai_lari'        => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            // Pull up (laki-laki)
            'pull_up'           => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'nilai_pull_up'     => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            // Chinning (perempuan)
            'chinning'          => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'nilai_chinning'    => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            'sit_up'            => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'nilai_sit_up'      => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            'push_up'           => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'nilai_push_up'     => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            // Shuttle run (waktu, detik)
            'shuttle_run'       => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],
            'nilai_shuttle_run' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            'nilai_jasmani_b'   => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            // Renang 25m (waktu, detik)
            'renang'            => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],
            'nilai_renang'      => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            'nilai_akhir'       => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],

            'catatan_instruktur' => ['type' => 'TEXT', 'null' => true],
            'lampiran'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'dinilai_oleh'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'status'            => ['type' => 'ENUM', 'constraint' => ['draft', 'final'], 'default' => 'draft'],

            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('kelas_peserta_id');
        $this->forge->addUniqueKey(['kelas_peserta_id', 'bulan', 'tahun']);
        $this->forge->createTable('penilaian', true);
    }

    public function down()
    {
        $this->forge->dropTable('penilaian', true);
    }
}
