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
        $selectedLokasi = $this->normalizeLokasi($this->request->getGet('lokasi'));

        $lokasiList = $this->applyPaketAktifFilter(new PaketModel(), $today)
            ->select('lokasi')
            ->where('lokasi IS NOT NULL', null, false)
            ->where('lokasi !=', '')
            ->groupBy('lokasi')
            ->orderBy('lokasi', 'ASC')
            ->findAll();

        $validLokasi = [];
        foreach ($lokasiList as $lokasi) {
            $key = $this->normalizeLokasi($lokasi['lokasi'] ?? '');
            if ($key !== '') {
                $validLokasi[$key] = $this->formatLokasi($key);
            }
        }

        if ($selectedLokasi !== '' && !array_key_exists($selectedLokasi, $validLokasi)) {
            $selectedLokasi = '';
        }

        $paketQuery = $this->applyPaketAktifFilter($this->m_paket, $today);

        if ($selectedLokasi !== '') {
            $paketQuery->where('lokasi', $selectedLokasi);
        }

        $paket = $paketQuery->orderBy('lokasi', 'ASC')
            ->orderBy('durasi_bulan', 'ASC')
            ->paginate($perPage, 'paket');

        $data = [
            'title' => 'Beranda',
            'active' => 'beranda',
            'paket' => $paket,
            'lokasi_list' => $validLokasi,
            'selected_lokasi' => $selectedLokasi,
            'pager' => $this->m_paket->pager,
        ];
        return view('front/home', $data);
    }

    public function paketFilter()
    {
        $today          = date('Y-m-d');
        $selectedLokasi = $this->normalizeLokasi($this->request->getGet('lokasi'));

        $paketQuery = $this->applyPaketAktifFilter($this->m_paket, $today);

        if ($selectedLokasi !== '') {
            $paketQuery->where('lokasi', $selectedLokasi);
        }

        $paket = $paketQuery->orderBy('lokasi', 'ASC')
            ->orderBy('durasi_bulan', 'ASC')
            ->findAll();

        $html = view('front/_paket_cards', ['paket' => $paket]);

        return $this->response->setJSON([
            'html'   => $html,
            'count'  => count($paket),
            'lokasi' => $selectedLokasi,
            'label'  => $selectedLokasi === '' ? '' : $this->formatLokasi($selectedLokasi),
        ]);
    }

    private function applyPaketAktifFilter(PaketModel $model, string $today): PaketModel
    {
        // Tampilkan paket aktif yang sedang berjalan (tanggal dalam rentang),
        // paket "coming soon" yang tanggal mulainya masih di masa depan,
        // ATAU paket yang belum mengisi tanggal mulai/selesai.
        return $model->where('status', 'aktif')
                     ->groupStart()
                         ->groupStart()
                             ->where('tanggal_mulai IS NOT NULL', null, false)
                             ->where('tanggal_mulai <=', $today)
                             ->where('tanggal_selesai IS NOT NULL', null, false)
                             ->where('tanggal_selesai >=', $today)
                         ->groupEnd()
                         ->orGroupStart()
                             ->where('tanggal_mulai IS NOT NULL', null, false)
                             ->where('tanggal_mulai >', $today)
                         ->groupEnd()
                         ->orGroupStart()
                             ->where('tanggal_mulai IS NULL', null, false)
                             ->orWhere('tanggal_mulai', '')
                             ->orWhere('tanggal_selesai IS NULL', null, false)
                             ->orWhere('tanggal_selesai', '')
                         ->groupEnd()
                     ->groupEnd();
    }

    private function normalizeLokasi(?string $lokasi): string
    {
        $lokasi = strtolower(trim((string) $lokasi));
        $lokasi = str_replace([' ', '-'], '_', $lokasi);
        $lokasi = preg_replace('/[^a-z0-9_]/', '', $lokasi) ?? '';
        $lokasi = preg_replace('/_+/', '_', $lokasi) ?? '';

        return trim($lokasi, '_');
    }

    private function formatLokasi(string $lokasi): string
    {
        return ucwords(str_replace('_', ' ', $lokasi));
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
