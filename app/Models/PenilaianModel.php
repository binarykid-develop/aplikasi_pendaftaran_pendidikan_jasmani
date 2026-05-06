<?php

namespace App\Models;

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
        'nilai_fisik',
        'nilai_teknik',
        'nilai_kedisiplinan',
        'nilai_kerjasama',
        'nilai_sikap',
        'nilai_rata_rata',
        'grade',
        'catatan_instruktur',
        'lampiran_modul',
        'dinilai_oleh',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'kelas_peserta_id' => 'required|integer',
        'bulan'            => 'required|integer|greater_than[0]|less_than[13]',
        'tahun'            => 'required|integer',
        'dinilai_oleh'     => 'required|integer',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks untuk menghitung rata-rata sebelum insert/update
    protected $beforeInsert = ['hitungRataRata'];
    protected $beforeUpdate = ['hitungRataRata'];

    /**
     * Hitung rata-rata nilai dan grade
     */
    protected function hitungRataRata(array $data)
    {
        if (isset($data['data'])) {
            $nilaiFields = ['nilai_fisik', 'nilai_teknik', 'nilai_kedisiplinan', 'nilai_kerjasama', 'nilai_sikap'];
            $total = 0;
            $count = 0;
            
            foreach ($nilaiFields as $field) {
                if (isset($data['data'][$field]) && $data['data'][$field] !== null) {
                    $total += $data['data'][$field];
                    $count++;
                }
            }
            
            if ($count > 0) {
                $rataRata = $total / $count;
                $data['data']['nilai_rata_rata'] = round($rataRata, 2);
                $data['data']['grade'] = $this->hitungGrade($rataRata);
            }
        }
        
        return $data;
    }

    /**
     * Hitung grade berdasarkan nilai rata-rata
     */
    private function hitungGrade($nilai)
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 70) return 'B';
        if ($nilai >= 60) return 'C';
        if ($nilai >= 50) return 'D';
        return 'E';
    }

    /**
     * Mendapatkan penilaian berdasarkan kelas peserta dan periode
     */
    public function getPenilaianByKelasPesertaAndPeriode($kelasPesertaId, $bulan, $tahun)
    {
        return $this->where('kelas_peserta_id', $kelasPesertaId)
                    ->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->first();
    }

    /**
     * Mendapatkan riwayat penilaian peserta
     */
    public function getRiwayatPenilaianPeserta($kelasPesertaId)
    {
        return $this->where('kelas_peserta_id', $kelasPesertaId)
                    ->orderBy('tahun', 'DESC')
                    ->orderBy('bulan', 'DESC')
                    ->findAll();
    }

    /**
     * Mendapatkan penilaian lengkap dengan detail peserta
     */
    public function getPenilaianWithDetails($id)
    {
        return $this->select('penilaian.*, 
                             peserta.nama_lengkap as nama_peserta,
                             peserta.foto,
                             jadwal.hari,
                             jadwal.jam_mulai,
                             instruktur.nama_lengkap as nama_instruktur')
                    ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
                    ->join('instruktur', 'instruktur.id = penilaian.dinilai_oleh')
                    ->where('penilaian.id', $id)
                    ->first();
    }

    /**
     * Mendapatkan daftar penilaian berdasarkan jadwal dan periode
     */
    public function getPenilaianByJadwalAndPeriode($jadwalId, $bulan, $tahun)
    {
        return $this->select('penilaian.*, 
                             peserta.nama_lengkap,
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

    /**
     * Mendapatkan statistik penilaian kelas
     */
    public function getStatistikPenilaianKelas($jadwalId, $bulan, $tahun)
    {
        $result = $this->select('AVG(nilai_rata_rata) as rata_rata_kelas,
                                MAX(nilai_rata_rata) as nilai_tertinggi,
                                MIN(nilai_rata_rata) as nilai_terendah,
                                COUNT(*) as jumlah_peserta')
                       ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                       ->where('kelas_peserta.jadwal_id', $jadwalId)
                       ->where('penilaian.bulan', $bulan)
                       ->where('penilaian.tahun', $tahun)
                       ->where('penilaian.status', 'final')
                       ->first();
        
        // Hitung distribusi grade
        $grades = $this->select('grade, COUNT(*) as jumlah')
                       ->join('kelas_peserta', 'kelas_peserta.id = penilaian.kelas_peserta_id')
                       ->where('kelas_peserta.jadwal_id', $jadwalId)
                       ->where('penilaian.bulan', $bulan)
                       ->where('penilaian.tahun', $tahun)
                       ->where('penilaian.status', 'final')
                       ->groupBy('grade')
                       ->findAll();
        
        $distribusiGrade = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];
        foreach ($grades as $grade) {
            if ($grade['grade']) {
                $distribusiGrade[$grade['grade']] = (int)$grade['jumlah'];
            }
        }
        
        return [
            'rata_rata_kelas' => round($result['rata_rata_kelas'] ?? 0, 2),
            'nilai_tertinggi' => round($result['nilai_tertinggi'] ?? 0, 2),
            'nilai_terendah'  => round($result['nilai_terendah'] ?? 0, 2),
            'jumlah_peserta'  => (int)($result['jumlah_peserta'] ?? 0),
            'distribusi_grade' => $distribusiGrade
        ];
    }

    /**
     * Finalisasi penilaian (ubah status dari draft ke final)
     */
    public function finalisasiPenilaian($id)
    {
        return $this->update($id, ['status' => 'final']);
    }

    /**
     * Mendapatkan nama bulan dalam bahasa Indonesia
     */
    public function getNamaBulan($bulan)
    {
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        return $namaBulan[$bulan] ?? '';
    }
}
