<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesertaModel;

class PesertaAdmin extends BaseController
{
    protected $pesertaModel;
    
    public function __construct()
    {
        $this->pesertaModel = new PesertaModel();
    }

    // Halaman daftar peserta
    public function index()
    {
        $this->pesertaModel->where('status', 'aktif');
        apply_lokasi_scope($this->pesertaModel, 'lokasi');

        $data = [
            'title'   => 'Data Peserta Aktif',
            'active'  => 'peserta',
            'peserta' => $this->pesertaModel->orderBy('nama_lengkap', 'ASC')->findAll()
        ];
        
        return view('admin/peserta/index', $data);
    }

    // Detail peserta
    public function detail($id)
    {
        $peserta = $this->pesertaModel->find($id);
        
        if (!$peserta) {
            return redirect()->to('/admin/peserta')->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'title'   => 'Detail Peserta',
            'active'  => 'peserta',
            'peserta' => $peserta
        ];
        
        return view('admin/peserta/detail', $data);
    }

    // Nonaktifkan peserta
    public function nonaktifkan($id)
    {
        $data = ['status' => 'nonaktif'];
        
        if ($this->pesertaModel->update($id, $data)) {
            return redirect()->to('/admin/peserta')->with('success', 'Peserta berhasil dinonaktifkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menonaktifkan peserta');
        }
    }

    // Aktifkan peserta
    public function aktifkan($id)
    {
        $data = ['status' => 'aktif'];
        
        if ($this->pesertaModel->update($id, $data)) {
            return redirect()->to('/admin/peserta')->with('success', 'Peserta berhasil diaktifkan');
        } else {
            return redirect()->back()->with('error', 'Gagal mengaktifkan peserta');
        }
    }
}
