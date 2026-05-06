<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasPesertaModel extends Model
{
    protected $table            = 'kelas_peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'transaksi_id',
        'peserta_id',
        'jadwal_id',
        'instruktur_id',
        'tanggal_bergabung',
        'tanggal_selesai',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'transaksi_id'       => 'required|integer',
        'peserta_id'         => 'required|integer',
        'jadwal_id'          => 'required|integer',
        'tanggal_bergabung'  => 'required|valid_date',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Mendapatkan daftar peserta berdasarkan jadwal (kelas)
     */
    public function getPesertaByJadwal($jadwalId)
    {
        return $this->select('kelas_peserta.*, peserta.nama_lengkap, peserta.email, peserta.no_telepon, peserta.foto')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->where('kelas_peserta.jadwal_id', $jadwalId)
                    ->where('kelas_peserta.status', 'aktif')
                    ->orderBy('peserta.nama_lengkap', 'ASC')
                    ->findAll();
    }

    /**
     * Mendapatkan kelas yang diikuti peserta
     */
    public function getKelasByPeserta($pesertaId)
    {
        return $this->select('kelas_peserta.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, jadwal.lokasi, instruktur.nama_lengkap as nama_instruktur')
                    ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
                    ->join('instruktur', 'instruktur.id = jadwal.instruktur_id')
                    ->where('kelas_peserta.peserta_id', $pesertaId)
                    ->findAll();
    }

    /**
     * Mendapatkan detail kelas peserta lengkap
     */
    public function getDetailKelasPeserta($id)
    {
        return $this->select('kelas_peserta.*, 
                             peserta.nama_lengkap as nama_peserta, 
                             peserta.email, 
                             peserta.no_telepon,
                             peserta.foto,
                             jadwal.hari, 
                             jadwal.jam_mulai, 
                             jadwal.jam_selesai, 
                             jadwal.lokasi,
                             instruktur.nama_lengkap as nama_instruktur,
                             paket.nama_paket,
                             paket.durasi_bulan,
                             transaksi.kode_transaksi,
                             transaksi.tanggal_mulai,
                             transaksi.tanggal_selesai')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
                    ->join('instruktur', 'instruktur.id = jadwal.instruktur_id')
                    ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id')
                    ->join('paket', 'paket.id = transaksi.paket_id')
                    ->where('kelas_peserta.id', $id)
                    ->first();
    }

    /**
     * Mendapatkan kelas berdasarkan instruktur
     */
    public function getKelasByInstruktur($instrukturId)
    {
        return $this->select('kelas_peserta.*, 
                             peserta.nama_lengkap as nama_peserta,
                             jadwal.hari, 
                             jadwal.jam_mulai')
                    ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                    ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
                    ->where('jadwal.instruktur_id', $instrukturId)
                    ->where('kelas_peserta.status', 'aktif')
                    ->findAll();
    }

    /**
     * Tambahkan peserta ke kelas otomatis setelah pembayaran lunas
     */
    public function tambahPesertaKeKelas($transaksiId, $pesertaId, $jadwalId)
    {
        // Ambil data transaksi
        $transaksiModel = new \App\Models\TransaksiModel();
        $transaksi = $transaksiModel->find($transaksiId);
        
        if (!$transaksi) {
            return false;
        }

        $data = [
            'transaksi_id'      => $transaksiId,
            'peserta_id'        => $pesertaId,
            'jadwal_id'         => $jadwalId,
            'tanggal_bergabung' => $transaksi['tanggal_mulai'] ?? date('Y-m-d'),
            'tanggal_selesai'   => $transaksi['tanggal_selesai'],
            'status'            => 'aktif'
        ];

        return $this->insert($data);
    }

    /**
     * Auto-assign peserta ke kelas instruktur berdasarkan lokasi pelatihan
     * Dipanggil setelah transaksi lunas
     */
    public function autoAssignPesertaByLokasi($transaksiId, $pesertaId, $lokasiPelatihan)
    {
        // Cari instruktur dengan lokasi yang sama
        $instrukturModel = new \App\Models\InstrukturModel();
        $instruktur = $instrukturModel->where('lokasi_pelatihan', strtoupper($lokasiPelatihan))
                                      ->where('status', 'aktif')
                                      ->first();

        if (!$instruktur) {
            log_message('error', "Tidak ada instruktur aktif dengan lokasi: {$lokasiPelatihan}");
            return false;
        }

        // Cari jadwal instruktur tersebut yang aktif
        $jadwalModel = new \App\Models\JadwalModel();
        $jadwal = $jadwalModel->where('instruktur_id', $instruktur['id'])
                              ->where('status', 'aktif')
                              ->first();

        if (!$jadwal) {
            log_message('error', "Instruktur {$instruktur['nama_lengkap']} tidak memiliki jadwal aktif");
            return false;
        }

        // Cek apakah peserta sudah terdaftar di kelas ini
        $existing = $this->where('transaksi_id', $transaksiId)
                         ->where('peserta_id', $pesertaId)
                         ->where('jadwal_id', $jadwal['id'])
                         ->first();

        if ($existing) {
            log_message('info', "Peserta {$pesertaId} sudah terdaftar di kelas jadwal {$jadwal['id']}");
            return true;
        }

        // Tambahkan peserta ke kelas
        $result = $this->tambahPesertaKeKelas($transaksiId, $pesertaId, $jadwal['id']);
        
        if ($result) {
            log_message('info', "Peserta {$pesertaId} berhasil auto-assign ke kelas instruktur {$instruktur['nama_lengkap']} (lokasi: {$lokasiPelatihan})");
        }

        return $result;
    }

    /**
     * Cek apakah peserta masih dalam masa aktif paket
     */
    public function isPaketAktif($transaksiId, $pesertaId)
    {
        $kelasPeserta = $this->where('transaksi_id', $transaksiId)
                             ->where('peserta_id', $pesertaId)
                             ->first();

        if (!$kelasPeserta) {
            return false;
        }

        $today = date('Y-m-d');
        $tanggalSelesai = $kelasPeserta['tanggal_selesai'];

        // Cek apakah masih dalam masa aktif
        return $today <= $tanggalSelesai;
    }

    /**
     * Get peserta dengan paket kadaluarsa
     */
    public function getPesertaPaketExpired($instrukturId = null)
    {
        $builder = $this->select('kelas_peserta.*, 
                                 peserta.nama_lengkap as nama_peserta,
                                 peserta.email,
                                 paket.nama_paket,
                                 transaksi.kode_transaksi,
                                 DATEDIFF(kelas_peserta.tanggal_selesai, CURDATE()) as sisa_hari')
                        ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
                        ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id')
                        ->join('paket', 'paket.id = transaksi.paket_id')
                        ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
                        ->where('kelas_peserta.tanggal_selesai <', date('Y-m-d'));

        if ($instrukturId) {
            $builder->where('jadwal.instruktur_id', $instrukturId);
        }

        return $builder->orderBy('kelas_peserta.tanggal_selesai', 'DESC')
                       ->findAll();
    }

    /**
     * Nonaktifkan kelas peserta yang sudah melewati masa aktif
     */
    public function autoNonAktifByTanggal(): int
    {
        $today = date('Y-m-d');

        return $this->where('status', 'aktif')
                    ->where('tanggal_selesai IS NOT NULL', null, false)
                    ->where('tanggal_selesai <', $today)
                    ->set(['status' => 'non-aktif'])
                    ->update();
    }
}
