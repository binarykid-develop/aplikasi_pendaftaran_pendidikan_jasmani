<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasPesertaModel extends Model
{
    protected $table = 'kelas_peserta';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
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
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'transaksi_id' => 'required|integer',
        'peserta_id' => 'required|integer',
        'jadwal_id' => 'required|integer',
        'tanggal_bergabung' => 'required|valid_date',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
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

    public function getPesertaByJadwalAndLokasi($jadwalId, string $lokasi): array
    {
        $builder = $this->select('kelas_peserta.*, peserta.nama_lengkap, peserta.email, peserta.no_telepon, peserta.foto, transaksi.lokasi_pelatihan')
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id')
            ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
            ->join('instruktur', 'instruktur.id = jadwal.instruktur_id', 'left')
            ->where('kelas_peserta.jadwal_id', $jadwalId)
            ->where('kelas_peserta.status', 'aktif');

        $this->applyPaketLokasiFilter($builder, $lokasi);

        return $builder->orderBy('peserta.nama_lengkap', 'ASC')->findAll();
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

    public function getDetailKelasPesertaByLokasi($id, string $lokasi): ?array
    {
        $builder = $this->select('kelas_peserta.*, 
                             peserta.nama_lengkap as nama_peserta, 
                             peserta.email, 
                             peserta.no_telepon,
                             peserta.foto,
                             peserta.jenis_kelamin,
                             jadwal.hari, 
                             jadwal.jam_mulai, 
                             jadwal.jam_selesai, 
                             jadwal.lokasi,
                             instruktur.nama_lengkap as nama_instruktur,
                             paket.nama_paket,
                             paket.durasi_bulan,
                             transaksi.kode_transaksi,
                             transaksi.lokasi_pelatihan,
                             transaksi.tanggal_mulai,
                             transaksi.tanggal_selesai')
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
            ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
            ->join('instruktur', 'instruktur.id = jadwal.instruktur_id')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id')
            ->join('paket', 'paket.id = transaksi.paket_id')
            ->where('kelas_peserta.id', $id);

        $this->applyPaketLokasiFilter($builder, $lokasi);

        return $builder->first();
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

    public function getPesertaAktifForPenilaianByLokasi(string $lokasi, int $bulan, int $tahun): array
    {
        $builder = $this->select('
                peserta.id as peserta_id,
                peserta.nama_lengkap,
                peserta.foto,
                peserta.email,
                COALESCE(NULLIF(transaksi.lokasi_pelatihan, \'\'), instruktur.lokasi_pelatihan, jadwal.lokasi) as lokasi,
                COUNT(kelas_peserta.id) as total_kelas,
                MIN(kelas_peserta.id) as kelas_peserta_id,
                penilaian.id as penilaian_id,
                penilaian.status as status_penilaian,
                penilaian.nilai_akhir,
                penilaian.bulan,
                penilaian.tahun
            ', false)
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id')
            ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
            ->join('instruktur', 'instruktur.id = jadwal.instruktur_id', 'left')
            ->join(
                'penilaian',
                'penilaian.kelas_peserta_id = kelas_peserta.id
                    AND penilaian.bulan = ' . (int) $bulan . '
                    AND penilaian.tahun = ' . (int) $tahun,
                'left'
            )
            ->where('kelas_peserta.status', 'aktif');

        $this->applyPaketLokasiFilter($builder, $lokasi);

        return $builder->groupBy('peserta.id')
            ->orderBy('peserta.nama_lengkap', 'ASC')
            ->findAll();
    }

    /**
     * Tambahkan peserta ke kelas otomatis setelah pembayaran lunas
     */
    public function tambahPesertaKeKelas($transaksiId, $pesertaId, $jadwalId, $instrukturId)
    {
        $transaksiModel = new \App\Models\TransaksiModel();
        $transaksi = $transaksiModel->find($transaksiId);

        if (!$transaksi) {
            return false;
        }

        // Anti duplicate
        $existing = $this->where('peserta_id', $pesertaId)
            ->where('jadwal_id', $jadwalId)
            ->first();

        if ($existing) {
            return true;
        }

        $data = [
            'transaksi_id' => $transaksiId,
            'peserta_id' => $pesertaId,
            'jadwal_id' => $jadwalId,
            'instruktur_id' => $instrukturId,
            'tanggal_bergabung' => $transaksi['tanggal_mulai'] ?? date('Y-m-d'),
            'tanggal_selesai' => $transaksi['tanggal_selesai'],
            'status' => 'aktif'
        ];

        return $this->insert($data);
    }

    /**
     * Auto-assign peserta ke kelas instruktur berdasarkan lokasi pelatihan
     * Dipanggil setelah transaksi lunas
     */
    public function autoAssignPesertaByLokasi($transaksiId, $pesertaId, $lokasiPelatihan)
    {
        $instrukturModel = new \App\Models\InstrukturModel();
        $instrukturId = $instrukturModel->getInstrukturIdByLokasi($lokasiPelatihan);
        $instruktur = $instrukturId ? $instrukturModel->find($instrukturId) : null;

        if (!$instruktur) {
            log_message('error', "Tidak ada instruktur aktif dengan lokasi: {$lokasiPelatihan}");
            return false;
        }

        $jadwalModel = new \App\Models\JadwalModel();
        $jadwalList = $jadwalModel->getJadwalByLokasiInstruktur($lokasiPelatihan);
        $jadwal = $jadwalList[0] ?? null;

        if (!$jadwal) {
            $jadwal = $jadwalModel->where('instruktur_id', $instruktur['id'])
            ->where('status', 'aktif')
            ->first();
        }

        if (!$jadwal) {
            log_message('error', "Tidak ada jadwal aktif untuk lokasi: {$lokasiPelatihan}");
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
        $result = $this->tambahPesertaKeKelas(
            $transaksiId,
            $pesertaId,
            $jadwal['id'],
            $jadwal['instruktur_id'] ?? $instruktur['id']
        );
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

    private function applyPaketLokasiFilter($builder, string $lokasi): void
    {
        $normalized = \App\Models\InstrukturModel::normalizeLokasi($lokasi);
        $escaped = $this->db->escape($normalized);
        $transaksiSql = \App\Models\InstrukturModel::lokasiSql('transaksi.lokasi_pelatihan');
        $instrukturSql = \App\Models\InstrukturModel::lokasiSql('instruktur.lokasi_pelatihan');
        $jadwalSql = \App\Models\InstrukturModel::lokasiSql('jadwal.lokasi');

        $builder->groupStart()
            ->where($transaksiSql . ' = ' . $escaped, null, false)
            ->orGroupStart()
                ->groupStart()
                    ->where('transaksi.lokasi_pelatihan IS NULL', null, false)
                    ->orWhere('transaksi.lokasi_pelatihan', '')
                ->groupEnd()
                ->groupStart()
                    ->where($instrukturSql . ' = ' . $escaped, null, false)
                    ->orWhere($jadwalSql . ' = ' . $escaped, null, false)
                ->groupEnd()
            ->groupEnd()
        ->groupEnd();
    }
}
