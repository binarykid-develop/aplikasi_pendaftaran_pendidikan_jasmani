<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddExcelEvaluationFieldsToPenilaian extends Migration
{
    public function up()
    {
        $fields = [
            'jenis_evaluasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'tahun',
                'comment'    => 'Template evaluasi dari master Excel',
            ],
            'lari_12_menit' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'after'      => 'jenis_evaluasi',
            ],
            'nilai_lari_12_menit' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'lari_12_menit',
            ],
            'pull_up_chinning' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'after'      => 'nilai_lari_12_menit',
            ],
            'nilai_pull_up_chinning' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'pull_up_chinning',
            ],
            'sit_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'after'      => 'nilai_pull_up_chinning',
            ],
            'nilai_sit_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'sit_up',
            ],
            'push_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'after'      => 'nilai_sit_up',
            ],
            'nilai_push_up' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'push_up',
            ],
            'shuttle_run' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'after'      => 'nilai_push_up',
            ],
            'nilai_shuttle_run' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'shuttle_run',
            ],
            'nilai_b' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'nilai_shuttle_run',
            ],
            'hasil_a_b' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'nilai_b',
                'comment'    => 'Hasil A+B:2',
            ],
            'renang_25m' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
                'after'      => 'hasil_a_b',
            ],
            'nilai_renang_25m' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'renang_25m',
            ],
            'nilai_akhir' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'null'       => true,
                'after'      => 'nilai_renang_25m',
            ],
            'lampiran' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'catatan_instruktur',
                'comment'    => 'File lampiran penilaian',
            ],
        ];

        foreach ($fields as $field => $definition) {
            $this->addFieldIfMissing($field, $definition);
        }

        if ($this->db->fieldExists('lampiran', 'penilaian') && $this->db->fieldExists('lampiran_modul', 'penilaian')) {
            $this->db->query("UPDATE penilaian SET lampiran = lampiran_modul WHERE (lampiran IS NULL OR lampiran = '') AND lampiran_modul IS NOT NULL AND lampiran_modul <> ''");
        }
    }

    public function down()
    {
        $fields = [
            'lampiran',
            'nilai_akhir',
            'nilai_renang_25m',
            'renang_25m',
            'hasil_a_b',
            'nilai_b',
            'nilai_shuttle_run',
            'shuttle_run',
            'nilai_push_up',
            'push_up',
            'nilai_sit_up',
            'sit_up',
            'nilai_pull_up_chinning',
            'pull_up_chinning',
            'nilai_lari_12_menit',
            'lari_12_menit',
            'jenis_evaluasi',
        ];

        foreach ($fields as $field) {
            if (! $this->db->fieldExists($field, 'penilaian')) {
                continue;
            }

            $this->forge->dropColumn('penilaian', $field);
        }
    }

    private function addFieldIfMissing(string $field, array $definition): void
    {
        if ($this->db->fieldExists($field, 'penilaian')) {
            return;
        }

        $this->forge->addColumn('penilaian', [
            $field => $definition,
        ]);
    }
}
