<?php

namespace App\Controllers\Instruktur;

use App\Controllers\BaseController;
use App\Models\JadwalModel;
use App\Models\KelasPesertaModel;

class Dashboard extends BaseController
{
    protected $jadwalModel;
    protected $kelasPesertaModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->kelasPesertaModel = new KelasPesertaModel();
    }

    public function index()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil data statistik
        $data['title'] = 'Dashboard Instruktur';
        $data['jadwal_list'] = $this->jadwalModel->getJadwalByInstruktur($instrukturId);
        
        // Ambil peserta dengan paket expired
        $data['peserta_expired'] = $this->kelasPesertaModel->getPesertaPaketExpired($instrukturId);
        
        // Hitung total peserta aktif
        $totalPesertaAktif = 0;
        $totalPesertaExpired = count($data['peserta_expired']);
        
        foreach ($data['jadwal_list'] as $jadwal) {
            $pesertaList = $this->kelasPesertaModel->getPesertaByJadwal($jadwal['id']);
            $totalPesertaAktif += count($pesertaList);
        }
        
        $data['total_peserta_aktif'] = $totalPesertaAktif;
        $data['total_peserta_expired'] = $totalPesertaExpired;
        
        return view('instruktur/dashboard', $data);
    }
}
