<?php

namespace App\Models;

use CodeIgniter\Model;

class PaketModel extends Model
{
    protected $table            = 'paket';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_paket',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_bulan',
        'harga',
        'diskon',
        'kode_voucher',
        'deskripsi',
        'fasilitas',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'nama_paket'   => 'required|min_length[3]|max_length[255]',
        'durasi_bulan' => 'required|integer',
        'harga'        => 'required|decimal',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getPaketAktif()
    {
        return $this->getPaketAktifByTanggal();
    }

    public function getPaketAktifByTanggal()
    {
        $today = date('Y-m-d');

        return $this->where('status', 'aktif')
                    ->groupStart()
                        ->where('tanggal_mulai IS NULL', null, false)
                        ->orWhere('tanggal_mulai <=', $today)
                    ->groupEnd()
                    ->groupStart()
                        ->where('tanggal_selesai IS NULL', null, false)
                        ->orWhere('tanggal_selesai >=', $today)
                    ->groupEnd()
                    ->orderBy('durasi_bulan', 'ASC')
                    ->findAll();
    }

    public function isPaketAktifSekarang(array $paket): bool
    {
        if (($paket['status'] ?? '') !== 'aktif') {
            return false;
        }

        $today = date('Y-m-d');
        $mulai = $paket['tanggal_mulai'] ?? null;
        $selesai = $paket['tanggal_selesai'] ?? null;

        if (!empty($mulai) && $mulai > $today) {
            return false;
        }

        if (!empty($selesai) && $selesai < $today) {
            return false;
        }

        return true;
    }

    public function autoNonAktifByTanggal(): int
    {
        $today = date('Y-m-d');

        return $this->where('status', 'aktif')
                    ->where('tanggal_selesai IS NOT NULL', null, false)
                    ->where('tanggal_selesai <', $today)
                    ->set(['status' => 'non-aktif'])
                    ->update();
    }

    public function getPaketByDurasi($durasi)
    {
        return $this->where('durasi_bulan', $durasi)
                    ->where('status', 'aktif')
                    ->findAll();
    }
}
