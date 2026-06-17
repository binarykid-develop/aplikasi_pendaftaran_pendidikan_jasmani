<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;

class AbsensiPeserta extends BaseController
{
    protected $absensiModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
    }

    public function index()
    {
        $pesertaId = session()->get('peserta_id');

        if (!$pesertaId) {
            return redirect()->to('/peserta/login');
        }

        $bulan = $this->normalizeBulan($this->request->getGet('bulan'), (int) date('n'));
        $tahun = $this->normalizeTahun($this->request->getGet('tahun'), (int) date('Y'));

        $data = [
            'title' => 'Rekap Absensi Harian',
            'active' => 'absensi',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => $this->getNamaBulan($bulan),
            'bulan_options' => $this->getBulanOptions(),
            'tahun_options' => $this->getTahunOptions($tahun),
            'riwayat_absensi' => $this->absensiModel->getRekapAbsensiByPeserta($pesertaId, $bulan, $tahun),
            'statistik' => $this->absensiModel->getStatistikKehadiranByPeserta($pesertaId, $bulan, $tahun),
        ];

        return view('peserta/absensi/index', $data);
    }

    private function normalizeBulan($value, int $default): int
    {
        $bulan = (int) ($value ?: $default);

        return $bulan >= 1 && $bulan <= 12 ? $bulan : $default;
    }

    private function normalizeTahun($value, int $default): int
    {
        $tahun = (int) ($value ?: $default);
        $maxTahun = (int) date('Y') + 1;

        return $tahun >= 2000 && $tahun <= $maxTahun ? $tahun : $default;
    }

    private function getBulanOptions(): array
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }

    private function getNamaBulan(int $bulan): string
    {
        $options = $this->getBulanOptions();

        return $options[$bulan] ?? '';
    }

    private function getTahunOptions(int $selectedTahun): array
    {
        $currentYear = (int) date('Y');
        $years = range($currentYear + 1, $currentYear - 5);
        $years[] = $selectedTahun;
        $years = array_values(array_unique($years));
        rsort($years);

        return $years;
    }
}
