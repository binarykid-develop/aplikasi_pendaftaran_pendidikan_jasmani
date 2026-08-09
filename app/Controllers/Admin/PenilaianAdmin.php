<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PenilaianModel;

class PenilaianAdmin extends BaseController
{
    protected $penilaianModel;

    public function __construct()
    {
        $this->penilaianModel = new PenilaianModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Validasi Penilaian Draft',
            'active' => 'penilaian_draft',
            'status' => 'draft',
            'penilaian' => $this->penilaianModel->getPenilaianAdminByStatus('draft', scope_lokasi()),
        ];

        return view('admin/penilaian/index', $data);
    }

    public function finalList()
    {
        $data = [
            'title' => 'Penilaian Final',
            'active' => 'penilaian_final',
            'status' => 'final',
            'penilaian' => $this->penilaianModel->getPenilaianAdminByStatus('final', scope_lokasi()),
        ];

        return view('admin/penilaian/index', $data);
    }

    public function detail($id)
    {
        $penilaian = $this->penilaianModel->getPenilaianWithDetails($id);

        if (!$penilaian) {
            return redirect()->to('/admin/penilaian')->with('error', 'Data penilaian tidak ditemukan');
        }

        // Admin cabang hanya boleh melihat penilaian di lokasinya
        if (!lokasi_diizinkan($penilaian['lokasi_pelatihan'] ?? '')) {
            return redirect()->to('/admin/penilaian')->with('error', 'Data penilaian tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Penilaian',
            'active' => ($penilaian['status'] ?? 'draft') === 'final' ? 'penilaian_final' : 'penilaian_draft',
            'penilaian' => $penilaian,
            'nama_bulan' => $this->penilaianModel->getNamaBulan($penilaian['bulan'] ?? date('n')),
        ];

        return view('admin/penilaian/detail', $data);
    }

    public function finalisasi($id)
    {
        $penilaian = $this->penilaianModel->find($id);

        if (!$penilaian) {
            return redirect()->to('/admin/penilaian')->with('error', 'Data penilaian tidak ditemukan');
        }

        if (($penilaian['status'] ?? 'draft') === 'final') {
            return redirect()->to('/admin/penilaian/detail/' . $id)->with('warning', 'Penilaian sudah final.');
        }

        if ($this->penilaianModel->finalisasiPenilaian($id)) {
            return redirect()->to('/admin/penilaian/final')->with('success', 'Penilaian berhasil difinalisasi.');
        }

        return redirect()->to('/admin/penilaian/detail/' . $id)->with('error', 'Gagal memfinalisasi penilaian.');
    }
}
