<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'peserta_id',
        'paket_id',
        'lokasi_pelatihan',
        'kode_transaksi',
        'tanggal_transaksi',
        'total_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'tanggal_upload_bukti',
        'status_pembayaran',
        'tanggal_mulai',
        'tanggal_selesai',
        'catatan_admin'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'peserta_id'        => 'required|integer',
        'paket_id'          => 'required|integer',
        'total_bayar'       => 'required|decimal',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getTransaksiWithDetails($id = null, ?string $lokasi = null)
    {
        $builder = $this->select('transaksi.*, peserta.nama_lengkap as nama_peserta, peserta.email, paket.nama_paket, paket.durasi_bulan')
                        ->join('peserta', 'peserta.id = transaksi.peserta_id')
                        ->join('paket', 'paket.id = transaksi.paket_id');

        if ($id !== null) {
            return $builder->where('transaksi.id', $id)->first();
        }

        $this->applyLokasiPelatihan($builder, $lokasi);

        return $builder->orderBy('transaksi.created_at', 'DESC')->findAll();
    }

    public function getTransaksiByStatus($status, ?string $lokasi = null)
    {
        $builder = $this->select('transaksi.*, peserta.nama_lengkap as nama_peserta, peserta.email, paket.nama_paket, paket.durasi_bulan')
                    ->join('peserta', 'peserta.id = transaksi.peserta_id')
                    ->join('paket', 'paket.id = transaksi.paket_id')
                    ->where('transaksi.status_pembayaran', $status);

        $this->applyLokasiPelatihan($builder, $lokasi);

        return $builder->orderBy('transaksi.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Terapkan filter lokasi_pelatihan (dinormalisasi) bila $lokasi tidak null.
     */
    private function applyLokasiPelatihan($builder, ?string $lokasi): void
    {
        if ($lokasi === null || $lokasi === '') {
            return;
        }

        $normalized = InstrukturModel::normalizeLokasi($lokasi);
        $builder->where(
            InstrukturModel::lokasiSql('transaksi.lokasi_pelatihan') . ' = ' . $this->db->escape($normalized),
            null,
            false
        );
    }

    public function getTransaksiByPeserta($peserta_id)
    {
        return $this->select('transaksi.*, paket.nama_paket, paket.durasi_bulan')
                    ->join('paket', 'paket.id = transaksi.paket_id')
                    ->where('transaksi.peserta_id', $peserta_id)
                    ->orderBy('transaksi.created_at', 'DESC')
                    ->findAll();
    }

    public function generateKodeTransaksi()
    {
        $prefix = 'TRX';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));
        
        return $prefix . $date . $random;
    }

    public function updateStatusPembayaran($id, $status, $catatan = null)
    {
        $data = [
            'status_pembayaran' => $status,
        ];
        
        if ($catatan !== null) {
            $data['catatan_admin'] = $catatan;
        }
        
        if ($status === 'lunas') {
            $transaksi = $this->find($id);
            if ($transaksi) {
                $paket = model('PaketModel')->find($transaksi['paket_id']);
                if ($paket) {
                    $today = date('Y-m-d');
                    $paketMulai = $paket['tanggal_mulai'] ?? null;
                    $paketSelesai = $paket['tanggal_selesai'] ?? null;

                    $tanggalMulai = $today;
                    if (!empty($paketMulai) && $today < $paketMulai) {
                        $tanggalMulai = $paketMulai;
                    }

                    if ((int) ($paket['durasi_bulan'] ?? 0) > 0) {
                        $tanggalSelesai = date('Y-m-d', strtotime($tanggalMulai . ' +' . $paket['durasi_bulan'] . ' months'));
                    } else {
                        $tanggalSelesai = !empty($paketSelesai) ? $paketSelesai : $tanggalMulai;
                    }

                    if (!empty($paketSelesai) && $tanggalSelesai > $paketSelesai) {
                        $tanggalSelesai = $paketSelesai;
                    }

                    if ($tanggalSelesai < $tanggalMulai) {
                        $tanggalSelesai = $tanggalMulai;
                    }

                    $data['tanggal_mulai'] = $tanggalMulai;
                    $data['tanggal_selesai'] = $tanggalSelesai;
                }
            }
        }
        
        return $this->update($id, $data);
    }

    public function countByStatus($status)
    {
        return $this->where('status_pembayaran', $status)->countAllResults();
    }
}
