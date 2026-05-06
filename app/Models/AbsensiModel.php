<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kelas_peserta_id',
        'tanggal_absensi',
        'waktu_absensi',
        'status_kehadiran',
        'keterangan',
        'lampiran',
        'dicatat_oleh'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'kelas_peserta_id'  => 'required|integer',
        'tanggal_absensi'   => 'required|valid_date',
        'status_kehadiran'  => 'required|in_list[hadir,izin,sakit,alpha]',
        'dicatat_oleh'      => 'required|integer',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Mendapatkan absensi berdasarkan kelas peserta dan tanggal
     */
    public function getAbsensiByKelasPesertaAndDate($kelasPesertaId, $tanggal)
    {
        return $this->where('kelas_peserta_id', $kelasPesertaId)
                    ->where('tanggal_absensi', $tanggal)
                    ->first();
    }

    /**
     * Mendapatkan rekap absensi peserta
     */
    public function getRekapAbsensiPeserta($kelasPesertaId, $bulan = null, $tahun = null)
    {
        $builder = $this->where('kelas_peserta_id', $kelasPesertaId);
        
        if ($bulan && $tahun) {
            $builder->where('MONTH(tanggal_absensi)', $bulan)
                   ->where('YEAR(tanggal_absensi)', $tahun);
        }
        
        return $builder->orderBy('tanggal_absensi', 'DESC')->findAll();
    }

    /**
     * Mendapatkan absensi berdasarkan jadwal dan tanggal
     */
    public function getAbsensiByJadwalAndDate($jadwalId, $tanggal)
    {
        return $this->select('absensi.*, 
                             peserta.nama_lengkap, 
                             peserta.foto,
                             kelas_peserta.id as kelas_peserta_id')
                    ->join('kelas_peserta', 'kelas_peserta.id = absensi.kelas_peserta_id')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->where('kelas_peserta.jadwal_id', $jadwalId)
                    ->where('absensi.tanggal_absensi', $tanggal)
                    ->findAll();
    }

    /**
     * Mendapatkan statistik kehadiran peserta
     */
    public function getStatistikKehadiran($kelasPesertaId, $bulan = null, $tahun = null)
    {
        $builder = $this->select('status_kehadiran, COUNT(*) as jumlah')
                       ->where('kelas_peserta_id', $kelasPesertaId)
                       ->groupBy('status_kehadiran');
        
        if ($bulan && $tahun) {
            $builder->where('MONTH(tanggal_absensi)', $bulan)
                   ->where('YEAR(tanggal_absensi)', $tahun);
        }
        
        $result = $builder->findAll();
        
        // Format hasil menjadi array yang lebih mudah digunakan
        $statistik = [
            'hadir' => 0,
            'izin'  => 0,
            'sakit' => 0,
            'alpha' => 0,
            'total' => 0
        ];
        
        foreach ($result as $row) {
            $statistik[$row['status_kehadiran']] = (int)$row['jumlah'];
            $statistik['total'] += (int)$row['jumlah'];
        }
        
        // Hitung persentase kehadiran
        if ($statistik['total'] > 0) {
            $statistik['persentase_hadir'] = round(($statistik['hadir'] / $statistik['total']) * 100, 2);
        } else {
            $statistik['persentase_hadir'] = 0;
        }
        
        return $statistik;
    }

    /**
     * Input absensi massal untuk satu kelas pada tanggal tertentu
     */
    public function inputAbsensiMassal($jadwalId, $tanggal, $dataAbsensi, $instrukturId)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        foreach ($dataAbsensi as $data) {
            // Cek apakah sudah ada absensi untuk peserta ini pada tanggal yang sama
            $existing = $this->getAbsensiByKelasPesertaAndDate($data['kelas_peserta_id'], $tanggal);
            
            $absensiData = [
                'kelas_peserta_id' => $data['kelas_peserta_id'],
                'tanggal_absensi'  => $tanggal,
                'waktu_absensi'    => $data['waktu_absensi'] ?? date('H:i:s'),
                'status_kehadiran' => $data['status_kehadiran'],
                'keterangan'       => $data['keterangan'] ?? null,
                'lampiran'         => $data['lampiran'] ?? null,
                'dicatat_oleh'     => $instrukturId
            ];
            
            if ($existing) {
                // Update jika sudah ada
                $this->update($existing['id'], $absensiData);
            } else {
                // Insert jika belum ada
                $this->insert($absensiData);
            }
        }
        
        $db->transComplete();
        
        return $db->transStatus();
    }

    /**
     * Mendapatkan daftar tanggal absensi berdasarkan jadwal
     */
    public function getTanggalAbsensiByJadwal($jadwalId, $bulan = null, $tahun = null)
    {
        $builder = $this->select('DISTINCT tanggal_absensi')
                       ->join('kelas_peserta', 'kelas_peserta.id = absensi.kelas_peserta_id')
                       ->where('kelas_peserta.jadwal_id', $jadwalId);
        
        if ($bulan && $tahun) {
            $builder->where('MONTH(tanggal_absensi)', $bulan)
                   ->where('YEAR(tanggal_absensi)', $tahun);
        }
        
        return $builder->orderBy('tanggal_absensi', 'DESC')->findAll();
    }
}
