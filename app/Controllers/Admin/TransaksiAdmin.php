<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;

class TransaksiAdmin extends BaseController
{
    protected $transaksiModel;
    
    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    // Halaman transaksi pending
    public function pending()
    {
        $data = [
            'title'     => 'Transaksi Menunggu Verifikasi',
            'active'    => 'pembayaran_pending',
            'transaksi' => $this->transaksiModel->getTransaksiByStatus('pending', scope_lokasi())
        ];
        
        return view('admin/transaksi/pending', $data);
    }

    // Halaman transaksi lunas
    public function lunas()
    {
        $data = [
            'title'     => 'Transaksi Lunas',
            'active'    => 'pembayaran_lunas',
            'transaksi' => $this->transaksiModel->getTransaksiByStatus('lunas', scope_lokasi())
        ];
        
        return view('admin/transaksi/lunas', $data);
    }

    // Halaman semua transaksi
    public function semua()
    {
        $data = [
            'title'     => 'Semua Transaksi',
            'active'    => 'transaksi_semua',
            'transaksi' => $this->transaksiModel->getTransaksiWithDetails(null, scope_lokasi())
        ];
        
        return view('admin/transaksi/semua', $data);
    }

    // Detail transaksi
    public function detail($id)
    {
        $transaksi = $this->transaksiModel->getTransaksiWithDetails($id);
        
        if (!$transaksi) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // Admin cabang hanya boleh melihat transaksi di lokasinya
        if (!lokasi_diizinkan($transaksi['lokasi_pelatihan'] ?? '')) {
            return redirect()->to('/admin/transaksi/pending')->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'title'     => 'Detail Transaksi',
            'active'    => 'pembayaran_pending',
            'transaksi' => $transaksi
        ];
        
        return view('admin/transaksi/detail', $data);
    }

    // Verifikasi pembayaran (setujui)
    public function verifikasi($id)
    {
        $catatan = $this->request->getPost('catatan_admin');

        if ($this->transaksiModel->updateStatusPembayaran($id, 'lunas', $catatan)) {
            // Setelah lunas, peserta akan otomatis muncul di halaman Adopsi Peserta
            // milik instruktur sesuai lokasi pelatihan. Instruktur yang akan
            // melakukan adopsi dan memetakan jadwal secara manual.
            $transaksi = $this->transaksiModel->find($id);

            if ($transaksi && !empty($transaksi['lokasi_pelatihan'])) {
                return redirect()->to('/admin/transaksi/pending')
                    ->with('success', 'Pembayaran berhasil diverifikasi. Peserta kini tersedia untuk diadopsi instruktur di lokasi ' . strtoupper($transaksi['lokasi_pelatihan']) . '.');
            }

            return redirect()->to('/admin/transaksi/pending')->with('success', 'Pembayaran berhasil diverifikasi');
        }

        return redirect()->back()->with('error', 'Gagal memverifikasi pembayaran');
    }

    // Tolak pembayaran
    public function tolak($id)
    {
        $catatan = $this->request->getPost('catatan_admin');
        
        if ($this->transaksiModel->updateStatusPembayaran($id, 'ditolak', $catatan)) {
            return redirect()->to('/admin/transaksi/pending')->with('success', 'Pembayaran ditolak');
        } else {
            return redirect()->back()->with('error', 'Gagal menolak pembayaran');
        }
    }
}
