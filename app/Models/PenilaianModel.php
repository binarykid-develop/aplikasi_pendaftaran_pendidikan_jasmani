<?php

namespace App\Models;

use App\Libraries\PenilaianRumus;
use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table            = 'penilaian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kelas_peserta_id',
        'bulan',
        'tahun',
        'lari',
        'nilai_lari',
        'pull_up',
        'nilai_pull_up',
        'chinning',
        'nilai_chinning',
        'sit_up',
        'nilai_sit_up',
        'push_up',
        'nilai_push_up',
        'shuttle_run',
        'nilai_shuttle_run',
        'nilai_jasmani_b',
        'nilai_jasmani_a_jasmani_b',
        'renang',
        'nilai_renang',
        'nilai_akhir',
        'catatan_instruktur',
        'lampiran',
        'dinilai_oleh',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'kelas_peserta_id' => 'required|integer',
        'bulan'            => 'required|integer|greater_than[0]|less_than[13]',
        'tahun'            => 'required|integer',
        'dinilai_oleh'     => 'permit_empty|integer',
        'status'           => 'permit_empty|in_list[draft,final]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    protected $beforeInsert = ['hitungNilaiOtomatis'];
    protected $beforeUpdate = ['hitungNilaiOtomatis'];

    /**
     * Hitung otomatis seluruh nilai dari hasil tes yang diinput.
     * Nilai dihitung server-side (otoritatif) berdasarkan jenis kelamin peserta,
     * mengabaikan nilai_* yang mungkin dikirim dari client.
     */
    protected function hitungNilaiOtomatis(array $data)
    {
        if (!isset($data['data']) || !is_array($data['data'])) {
            return $data;
        }

        $payload =& $data['data'];

        $kelasPesertaId = $payload['kelas_peserta_id'] ?? null;
        if ($kelasPesertaId === null && isset($data['id'])) {
            $id = is_array($data['id']) ? ($data['id'][0] ?? null) : $data['id'];
            if ($id !== null) {
                $existing       = $this->find($id);
                $kelasPesertaId = $existing['kelas_peserta_id'] ?? null;
            }
        }

        if ($kelasPesertaId === null) {
            return $data;
        }

        $jenisKelamin = $this->getJenisKelaminByKelasPeserta((int) $kelasPesertaId);
        $isLaki       = PenilaianRumus::isLaki($jenisKelamin);

        $hasil = [
            'lari'        => $payload['lari'] ?? null,
            'pull_up'     => $payload['pull_up'] ?? null,
            'chinning'    => $payload['chinning'] ?? null,
            'sit_up'      => $payload['sit_up'] ?? null,
            'push_up'     => $payload['push_up'] ?? null,
            'shuttle_run' => $payload['shuttle_run'] ?? null,
            'renang'      => $payload['renang'] ?? null,
        ];

        $nilai = PenilaianRumus::hitung((string) $jenisKelamin, $hasil);

        // Kosongkan kolom yang tidak relevan dengan jenis kelamin.
        if ($isLaki) {
            $payload['chinning']       = null;
            $payload['nilai_chinning'] = null;
        } else {
            $payload['pull_up']       = null;
            $payload['nilai_pull_up'] = null;
        }

        foreach (
            [
                'nilai_lari',
                'nilai_pull_up',
                'nilai_chinning',
                'nilai_sit_up',
                'nilai_push_up',
                'nilai_shuttle_run',
                'nilai_jasmani_b',
                'nilai_jasmani_a_jasmani_b',
                'nilai_renang',
                'nilai_akhir',
            ] as $field
        ) {
            if (array_key_exists($field, $nilai)) {
                $payload[$field] = $nilai[$field];
            }
        }

        return $data;
    }

    /**
     * Ambil jenis kelamin peserta dari kelas_peserta_id.
     */
    public function getJenisKelaminByKelasPeserta(int $kelasPesertaId): ?string
    {
        $row = $this->db->table('kelas_peserta')
            ->select('peserta.jenis_kelamin')
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
            ->where('kelas_peserta.id', $kelasPesertaId)
            ->get()
            ->getRowArray();

        return $row['jenis_kelamin'] ?? null;
    }

    /**
     * Hitung preview nilai tanpa menyimpan (untuk AJAX live preview).
     */
    public function previewNilai(int $kelasPesertaId, array $hasil): array
    {
        $jenisKelamin = $this->getJenisKelaminByKelasPeserta($kelasPesertaId);

        return PenilaianRumus::hitung((string) $jenisKelamin, $hasil);
    }

    public function getPenilaianByKelasPesertaAndPeriode($kelasPesertaId, $bulan, $tahun)
    {
        return $this->where('kelas_peserta_id', $kelasPesertaId)
                    ->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->first();
    }

    public function getRiwayatPenilaianPeserta($kelasPesertaId)
    {
        return $this->where('kelas_peserta_id', $kelasPesertaId)
                    ->orderBy('tahun', 'DESC')
                    ->orderBy('bulan', 'DESC')
                    ->findAll();
    }

    public function getPenilaianFinalByPeserta($pesertaId, ?int $bulan = null, ?int $tahun = null): array
    {
        $builder = $this->select('penilaian.*,
                                  kelas_peserta.id as kelas_peserta_id,
                                  peserta.jenis_kelamin,
                                  jadwal.hari,
                                  jadwal.jam_mulai,
                                  jadwal.jam_selesai,
                                  jadwal.lokasi as lokasi_jadwal,
                                  transaksi.lokasi_pelatihan,
                                  paket.nama_paket,
                                  instruktur.nama_lengkap as nama_instruktur')
            ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id', 'left')
            ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id', 'left')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id', 'left')
            ->join('paket', 'paket.id = transaksi.paket_id', 'left')
            ->join('instruktur', 'instruktur.id = penilaian.dinilai_oleh', 'left')
            ->where('kelas_peserta.peserta_id', $pesertaId)
            ->where('penilaian.status', 'final');

        if ($bulan !== null) {
            $builder->where('penilaian.bulan', $bulan);
        }

        if ($tahun !== null) {
            $builder->where('penilaian.tahun', $tahun);
        }

        return $builder->orderBy('penilaian.tahun', 'DESC')
            ->orderBy('penilaian.bulan', 'DESC')
            ->orderBy('penilaian.updated_at', 'DESC')
            ->findAll();
    }

    public function getPenilaianDetailForPeserta($penilaianId, $pesertaId): ?array
    {
        return $this->select('penilaian.*, 
                             peserta.nama_lengkap as nama_peserta,
                             peserta.email as email_peserta,
                             peserta.no_telepon as no_telepon_peserta,
                             peserta.jenis_kelamin,
                             peserta.foto,
                             jadwal.hari,
                             jadwal.jam_mulai,
                             jadwal.jam_selesai,
                             jadwal.lokasi as lokasi_jadwal,
                             transaksi.lokasi_pelatihan,
                             transaksi.kode_transaksi,
                             paket.nama_paket,
                             instruktur.nama_lengkap as nama_instruktur')
                    ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id', 'left')
                    ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id', 'left')
                    ->join('paket', 'paket.id = transaksi.paket_id', 'left')
                    ->join('instruktur', 'instruktur.id = penilaian.dinilai_oleh', 'left')
                    ->where('penilaian.id', $penilaianId)
                    ->where('kelas_peserta.peserta_id', $pesertaId)
                    ->where('penilaian.status', 'final')
                    ->first();
    }

    public function getPenilaianWithDetails($id)
    {
        return $this->select('penilaian.*, 
                             peserta.nama_lengkap as nama_peserta,
                             peserta.email as email_peserta,
                             peserta.no_telepon as no_telepon_peserta,
                             peserta.jenis_kelamin,
                             peserta.foto,
                             jadwal.hari,
                             jadwal.jam_mulai,
                             jadwal.jam_selesai,
                             jadwal.lokasi as lokasi_jadwal,
                             transaksi.lokasi_pelatihan,
                             transaksi.kode_transaksi,
                             paket.nama_paket,
                             instruktur.nama_lengkap as nama_instruktur')
                    ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
                    ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id', 'left')
                    ->join('paket', 'paket.id = transaksi.paket_id', 'left')
                    ->join('instruktur', 'instruktur.id = penilaian.dinilai_oleh', 'left')
                    ->where('penilaian.id', $id)
                    ->first();
    }

    public function getPenilaianAdminByStatus(string $status, ?string $lokasi = null): array
    {
        $builder = $this->select('penilaian.*,
                             peserta.nama_lengkap as nama_peserta,
                             peserta.email as email_peserta,
                             peserta.jenis_kelamin,
                             peserta.foto,
                             transaksi.lokasi_pelatihan,
                             paket.nama_paket,
                             instruktur.nama_lengkap as nama_instruktur')
            ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id', 'left')
            ->join('paket', 'paket.id = transaksi.paket_id', 'left')
            ->join('instruktur', 'instruktur.id = penilaian.dinilai_oleh', 'left')
            ->where('penilaian.status', $status);

        if ($lokasi !== null && $lokasi !== '') {
            $normalized = InstrukturModel::normalizeLokasi($lokasi);
            $builder->where(
                InstrukturModel::lokasiSql('transaksi.lokasi_pelatihan') . ' = ' . $this->db->escape($normalized),
                null,
                false
            );
        }

        return $builder->orderBy('penilaian.updated_at', 'DESC')
            ->findAll();
    }

    public function getPenilaianByJadwalAndPeriode($jadwalId, $bulan, $tahun)
    {
        return $this->select('penilaian.*, 
                             peserta.nama_lengkap,
                             peserta.jenis_kelamin,
                             peserta.foto,
                             kelas_peserta.id as kelas_peserta_id')
                    ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->where('kelas_peserta.jadwal_id', $jadwalId)
                    ->where('penilaian.bulan', $bulan)
                    ->where('penilaian.tahun', $tahun)
                    ->orderBy('peserta.nama_lengkap', 'ASC')
                    ->findAll();
    }

    public function getStatistikPenilaianKelas($jadwalId, $bulan, $tahun)
    {
        $result = $this->select('AVG(nilai_akhir) as rata_rata_kelas,
                                MAX(nilai_akhir) as nilai_tertinggi,
                                MIN(nilai_akhir) as nilai_terendah,
                                COUNT(*) as jumlah_peserta')
                       ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                       ->where('kelas_peserta.jadwal_id', $jadwalId)
                       ->where('penilaian.bulan', $bulan)
                       ->where('penilaian.tahun', $tahun)
                       ->where('penilaian.status', 'final')
                       ->first();

        $rows = $this->select('penilaian.nilai_akhir')
                       ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                       ->where('kelas_peserta.jadwal_id', $jadwalId)
                       ->where('penilaian.bulan', $bulan)
                       ->where('penilaian.tahun', $tahun)
                       ->where('penilaian.status', 'final')
                       ->findAll();

        $distribusiGrade = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];
        foreach ($rows as $row) {
            $grade = self::gradeFromNilai((float) ($row['nilai_akhir'] ?? 0));
            $distribusiGrade[$grade]++;
        }

        return [
            'rata_rata_kelas' => round($result['rata_rata_kelas'] ?? 0, 2),
            'nilai_tertinggi' => round($result['nilai_tertinggi'] ?? 0, 2),
            'nilai_terendah'  => round($result['nilai_terendah'] ?? 0, 2),
            'jumlah_peserta'  => (int) ($result['jumlah_peserta'] ?? 0),
            'distribusi_grade' => $distribusiGrade
        ];
    }

    public function finalisasiPenilaian($id)
    {
        return $this->where('id', $id)
            ->where('status', 'draft')
            ->set(['status' => 'final'])
            ->update();
    }

    /**
     * Grade tampilan (tidak disimpan), diturunkan dari nilai_akhir.
     */
    public static function gradeFromNilai(?float $nilai): string
    {
        $nilai = (float) $nilai;
        if ($nilai >= 85) {
            return 'A';
        }
        if ($nilai >= 70) {
            return 'B';
        }
        if ($nilai >= 60) {
            return 'C';
        }
        if ($nilai >= 50) {
            return 'D';
        }

        return 'E';
    }

    public function getNamaBulan($bulan)
    {
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return $namaBulan[(int) $bulan] ?? '';
    }
}
