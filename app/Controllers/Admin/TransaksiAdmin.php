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
            'transaksi' => $this->transaksiModel->getTransaksiByStatus('pending')
        ];
        
        return view('admin/transaksi/pending', $data);
    }

    // Halaman transaksi lunas
    public function lunas()
    {
        $data = [
            'title'     => 'Transaksi Lunas',
            'active'    => 'pembayaran_lunas',
            'transaksi' => $this->transaksiModel->getTransaksiByStatus('lunas')
        ];
        
        return view('admin/transaksi/lunas', $data);
    }

    // Halaman semua transaksi
    public function semua()
    {
        $data = [
            'title'     => 'Semua Transaksi',
            'active'    => 'transaksi_semua',
            'transaksi' => $this->transaksiModel->getTransaksiWithDetails()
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
            // Auto-assign peserta ke kelas instruktur berdasarkan lokasi yang dipilih
            $transaksi = $this->transaksiModel->find($id);
            if ($transaksi && !empty($transaksi['lokasi_pelatihan'])) {
                // Auto-assign ke kelas instruktur dengan lokasi yang sama
                $kelasPesertaModel = new \App\Models\KelasPesertaModel();
                $assigned = $kelasPesertaModel->autoAssignPesertaByLokasi(
                    $transaksi['id'],
                    $transaksi['peserta_id'],
                    $transaksi['lokasi_pelatihan']
                );
                
                if ($assigned) {
                    log_message('info', "Peserta {$transaksi['peserta_id']} berhasil auto-assign ke kelas dengan lokasi {$transaksi['lokasi_pelatihan']}");
                    return redirect()->to('/admin/transaksi/pending')->with('success', 'Pembayaran berhasil diverifikasi dan peserta telah ditambahkan ke kelas instruktur di lokasi ' . $transaksi['lokasi_pelatihan']);
                } else {
                    log_message('warning', "Gagal auto-assign peserta {$transaksi['peserta_id']} - tidak ada instruktur aktif dengan lokasi {$transaksi['lokasi_pelatihan']}");
                    return redirect()->to('/admin/transaksi/pending')->with('warning', 'Pembayaran diverifikasi tapi tidak ada instruktur di lokasi ' . $transaksi['lokasi_pelatihan'] . '. Silakan assign manual.');
                }
            } else {
                return redirect()->to('/admin/transaksi/pending')->with('success', 'Pembayaran berhasil diverifikasi');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal memverifikasi pembayaran');
        }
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
