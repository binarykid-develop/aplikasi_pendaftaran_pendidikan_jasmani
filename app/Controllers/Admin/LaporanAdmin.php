<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PendaftaranModel;
use App\Models\PesertaModel;
use App\Models\TransaksiModel;

class LaporanAdmin extends BaseController
{
    protected $pendaftaranModel;
    protected $pesertaModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->pesertaModel = new PesertaModel();
        $this->transaksiModel = new TransaksiModel();
    }

    public function pendaftaran()
    {
        $data = [
            'title' => 'Laporan Pendaftaran',
            'active' => 'laporan',
            'pendaftaran' => $this->pendaftaranModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/laporan/pendaftaran', $data);
    }

    public function peserta()
    {
        $data = [
            'title' => 'Laporan Peserta',
            'active' => 'laporan',
            'peserta' => $this->pesertaModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/laporan/peserta', $data);
    }

    public function pembayaran()
    {
        $data = [
            'title' => 'Laporan Pembayaran',
            'active' => 'laporan',
            'transaksi' => $this->transaksiModel->getTransaksiWithDetails(),
        ];

        return view('admin/laporan/pembayaran', $data);
    }
}
