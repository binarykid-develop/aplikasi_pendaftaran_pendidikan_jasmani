<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;

class TransaksiPeserta extends BaseController
{
    protected $transaksiModel;
    
    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
    }

    // Halaman daftar transaksi peserta
    public function index()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $data = [
            'title'     => 'Riwayat Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksiByPeserta(session()->get('peserta_id'))
        ];
        
        return view('peserta/transaksi/index', $data);
    }

    // Halaman pembayaran
    public function bayar($id)
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $transaksi = $this->transaksiModel->getTransaksiWithDetails($id);
        
        if (!$transaksi || $transaksi['peserta_id'] != session()->get('peserta_id')) {
            return redirect()->to('/peserta/transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        $data = [
            'title'     => 'Pembayaran',
            'transaksi' => $transaksi
        ];
        
        return view('peserta/transaksi/bayar', $data);
    }

    // Proses upload bukti pembayaran
    public function uploadBukti($id)
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $transaksi = $this->transaksiModel->find($id);
        
        if (!$transaksi || $transaksi['peserta_id'] != session()->get('peserta_id')) {
            return redirect()->to('/peserta/transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        // Validasi file
        $validation = \Config\Services::validation();
        
        $rules = [
            'bukti_pembayaran' => 'uploaded[bukti_pembayaran]|max_size[bukti_pembayaran,2048]|is_image[bukti_pembayaran]',
            'metode_pembayaran' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Upload bukti pembayaran
        $bukti = $this->request->getFile('bukti_pembayaran');
        $buktiName = null;
        
        if ($bukti->isValid() && !$bukti->hasMoved()) {
            $buktiName = $bukti->getRandomName();
            $bukti->move('uploads/bukti_pembayaran', $buktiName);
        }

        // Update transaksi
        $dataUpdate = [
            'bukti_pembayaran'     => $buktiName,
            'metode_pembayaran'    => $this->request->getPost('metode_pembayaran'),
            'tanggal_upload_bukti' => date('Y-m-d H:i:s'),
            'status_pembayaran'    => 'menunggu_verifikasi'
        ];

        if ($this->transaksiModel->update($id, $dataUpdate)) {
            return redirect()->to('/peserta/transaksi')->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengupload bukti pembayaran');
        }
    }

    // Detail transaksi
    public function detail($id)
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $transaksi = $this->transaksiModel->getTransaksiWithDetails($id);
        
        if (!$transaksi || $transaksi['peserta_id'] != session()->get('peserta_id')) {
            return redirect()->to('/peserta/transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        $data = [
            'title'     => 'Detail Transaksi',
            'transaksi' => $transaksi
        ];
        
        return view('peserta/transaksi/detail', $data);
    }
}
