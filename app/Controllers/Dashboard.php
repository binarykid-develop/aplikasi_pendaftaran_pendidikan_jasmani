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
        $lokasi = scope_lokasi();

        // Statistik Pendaftaran (scoped lokasi untuk admin cabang)
        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $totalPendaftar = $this->pendaftaranModel->countAllResults();

        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $pendaftarBaru = $this->pendaftaranModel->countByStatus('pending');

        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $pendaftarDisetujui = $this->pendaftaranModel->countByStatus('disetujui');

        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $pendaftarDitolak = $this->pendaftaranModel->countByStatus('ditolak');

        // Statistik Peserta
        $this->pesertaModel->where('status', 'aktif');
        apply_lokasi_scope($this->pesertaModel, 'lokasi');
        $totalPeserta = $this->pesertaModel->countAllResults();

        // Statistik Transaksi
        apply_lokasi_scope($this->transaksiModel, 'lokasi_pelatihan');
        $transaksiPending = $this->transaksiModel->countByStatus('pending');

        apply_lokasi_scope($this->transaksiModel, 'lokasi_pelatihan');
        $transaksiVerifikasi = $this->transaksiModel->countByStatus('menunggu_verifikasi');

        apply_lokasi_scope($this->transaksiModel, 'lokasi_pelatihan');
        $transaksiLunas = $this->transaksiModel->countByStatus('lunas');

        // Total Pendapatan (scoped)
        $this->transaksiModel->where('status_pembayaran', 'lunas');
        apply_lokasi_scope($this->transaksiModel, 'lokasi_pelatihan');
        $totalPendapatan = $this->transaksiModel->selectSum('total_bayar')
            ->get()
            ->getRow()
            ->total_bayar ?? 0;

        // Pendaftaran terbaru (scoped)
        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $pendaftaranTerbaru = $this->pendaftaranModel->orderBy('created_at', 'DESC')
            ->limit(5)
            ->find();

        $data = [
            'title' => 'Dashboard Admin',
            'active' => 'dashboard',

            // Statistik Pendaftaran
            'total_pendaftar' => $totalPendaftar,
            'pendaftar_baru' => $pendaftarBaru,
            'pendaftar_disetujui' => $pendaftarDisetujui,
            'pendaftar_ditolak' => $pendaftarDitolak,

            // Statistik Peserta
            'total_peserta' => $totalPeserta,

            // Statistik Transaksi
            'transaksi_pending' => $transaksiPending,
            'transaksi_verifikasi' => $transaksiVerifikasi,
            'transaksi_lunas' => $transaksiLunas,

            // Total Pendapatan
            'total_pendapatan' => $totalPendapatan,

            // Data untuk chart
            'pendaftaran_terbaru' => $pendaftaranTerbaru,
            'transaksi_terbaru' => $this->transaksiModel->getTransaksiWithDetails(null, $lokasi)
        ];
        
        return view('admin/dashboard', $data);
    }
}
