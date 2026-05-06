<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PendaftaranModel;
use App\Models\PesertaModel;
use App\Models\TransaksiModel;
use App\Models\PaketModel;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    protected $pendaftaranModel;
    protected $pesertaModel;
    protected $transaksiModel;
    protected $paketModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->pesertaModel = new PesertaModel();
        $this->transaksiModel = new TransaksiModel();
        $this->paketModel = new PaketModel();
    }

    public function index()
    {
        // Statistik untuk admin
        $data = [
            'title' => 'Dashboard Admin',
            'active' => 'dashboard',
            
            // Statistik Pendaftaran
            'total_pendaftar' => $this->pendaftaranModel->countAllResults(),
            'pendaftar_baru' => $this->pendaftaranModel->countByStatus('pending'),
            'pendaftar_disetujui' => $this->pendaftaranModel->countByStatus('disetujui'),
            'pendaftar_ditolak' => $this->pendaftaranModel->countByStatus('ditolak'),
            
            // Statistik Peserta
            'total_peserta' => $this->pesertaModel->where('status', 'aktif')->countAllResults(),
            
            // Statistik Transaksi
            'transaksi_pending' => $this->transaksiModel->countByStatus('pending'),
            'transaksi_verifikasi' => $this->transaksiModel->countByStatus('menunggu_verifikasi'),
            'transaksi_lunas' => $this->transaksiModel->countByStatus('lunas'),
            
            // Total Pendapatan
            'total_pendapatan' => $this->transaksiModel->where('status_pembayaran', 'lunas')
                                                      ->selectSum('total_bayar')
                                                      ->get()
                                                      ->getRow()
                                                      ->total_bayar ?? 0,
            
            // Data untuk chart
            'pendaftaran_terbaru' => $this->pendaftaranModel->orderBy('created_at', 'DESC')
                                                           ->limit(5)
                                                           ->find(),
            'transaksi_terbaru' => $this->transaksiModel->getTransaksiWithDetails()
        ];
        
        return view('admin/dashboard', $data);
    }
}
