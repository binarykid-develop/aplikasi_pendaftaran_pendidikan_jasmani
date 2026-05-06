<?php

namespace App\Controllers;

use App\Models\GaleriModel;
use App\Models\GaleriFotoModel;
use App\Models\PaketModel;

class FrontController extends BaseController
{
    protected $m_galeri;
    protected $m_galeri_foto;
    protected $m_paket;

    public function __construct()
    {
        $this->m_galeri = new GaleriModel();
        $this->m_galeri_foto = new GaleriFotoModel();
        $this->m_paket = new PaketModel();
    }

    public function index()
    {
        $perPage = 6;
        $today = date('Y-m-d');

        $paket = $this->m_paket->where('status', 'aktif')
                               ->groupStart()
                                   ->where('tanggal_mulai IS NULL', null, false)
                                   ->orWhere('tanggal_mulai <=', $today)
                               ->groupEnd()
                               ->groupStart()
                                   ->where('tanggal_selesai IS NULL', null, false)
                                   ->orWhere('tanggal_selesai >=', $today)
                               ->groupEnd()
                               ->orderBy('durasi_bulan', 'ASC')
                               ->paginate($perPage, 'paket');

        $data = [
            'title' => 'Beranda',
            'active' => 'beranda',
            'paket' => $paket,
            'pager' => $this->m_paket->pager,
        ];
        return view('front/home', $data);
    }

    public function galeri()
    {
        $galeri = $this->m_galeri->orderBy('created_at', 'DESC')->findAll();
        
        // Get photos for each gallery
        foreach ($galeri as &$item) {
            $item['photos'] = $this->m_galeri_foto->where('galeri_id', $item['id'])->findAll();
        }

        $data = [
            'title' => 'Galeri',
            'active' => 'galeri',
            'galeri' => $galeri,
        ];
        return view('front/galeri', $data);
    }

    public function kontak()
    {
        $data = [
            'title' => 'Kontak',
            'active' => 'kontak',
        ];
        return view('front/kontak', $data);
    }

    public function visiMisi()
    {
        $data = [
            'title' => 'Visi & Misi',
            'active' => 'visi_misi',
        ];
        return view('front/visi_misi', $data);
    }
}
