<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\PesertaModel;

class DashboardPeserta extends BaseController
{
    protected $transaksiModel;
    protected $pesertaModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->pesertaModel = new PesertaModel();
    }

    public function index()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $pesertaId = session()->get('peserta_id');
        
        // Data peserta
        $peserta = $this->pesertaModel->find($pesertaId);
        
        // Transaksi peserta
        $transaksi = $this->transaksiModel->getTransaksiByPeserta($pesertaId);
        
        // Transaksi aktif (lunas)
        $transaksiAktif = $this->transaksiModel->where('peserta_id', $pesertaId)
                                               ->where('status_pembayaran', 'lunas')
                                               ->where('tanggal_selesai >=', date('Y-m-d'))
                                               ->orderBy('tanggal_selesai', 'ASC')
                                               ->first();
        
        $data = [
            'title' => 'Dashboard Peserta',
            'peserta' => $peserta,
            'transaksi' => $transaksi,
            'transaksi_aktif' => $transaksiAktif,
            'total_transaksi' => count($transaksi),
            'transaksi_pending' => $this->transaksiModel->where('peserta_id', $pesertaId)
                                                        ->whereIn('status_pembayaran', ['belum_bayar', 'menunggu_verifikasi'])
                                                        ->countAllResults(),
            'transaksi_lunas' => $this->transaksiModel->where('peserta_id', $pesertaId)
                                                      ->where('status_pembayaran', 'lunas')
                                                      ->countAllResults(),
        ];
        
        return view('peserta/dashboard', $data);
    }
}
