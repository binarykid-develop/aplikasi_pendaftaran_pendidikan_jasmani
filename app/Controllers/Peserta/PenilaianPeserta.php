<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\PenilaianModel;

class PenilaianPeserta extends BaseController
{
    protected $penilaianModel;

    public function __construct()
    {
        $this->penilaianModel = new PenilaianModel();
    }

    public function index()
    {
        $pesertaId = session()->get('peserta_id');

        if (!$pesertaId) {
            return redirect()->to('/peserta/login');
        }

        $bulan = $this->normalizeOptionalBulan($this->request->getGet('bulan'));
        $tahun = $this->normalizeOptionalTahun($this->request->getGet('tahun'));
        $penilaian = $this->penilaianModel->getPenilaianFinalByPeserta($pesertaId, $bulan, $tahun);

        $data = [
            'title' => 'Penilaian Bulanan',
            'active' => 'penilaian',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bulan_options' => $this->getBulanOptions(),
            'tahun_options' => $this->getTahunOptions($tahun),
            'penilaian' => $penilaian,
            'statistik' => $this->buildStatistik($penilaian),
        ];

        return view('peserta/penilaian/index', $data);
    }

    public function detail($id)
    {
        $pesertaId = session()->get('peserta_id');

        if (!$pesertaId) {
            return redirect()->to('/peserta/login');
        }

        $penilaian = $this->penilaianModel->getPenilaianDetailForPeserta($id, $pesertaId);

        if (!$penilaian) {
            return redirect()->to('/peserta/penilaian')
                ->with('error', 'Data penilaian tidak ditemukan atau belum difinalisasi.');
        }

        return view('peserta/penilaian/detail', [
            'title' => 'Detail Penilaian Bulanan',
            'active' => 'penilaian',
            'penilaian' => $penilaian,
            'nama_bulan' => $this->penilaianModel->getNamaBulan($penilaian['bulan'] ?? date('n')),
        ]);
    }

    private function normalizeOptionalBulan($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $bulan = (int) $value;

        return $bulan >= 1 && $bulan <= 12 ? $bulan : null;
    }

    private function normalizeOptionalTahun($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $tahun = (int) $value;
        $maxTahun = (int) date('Y') + 1;

        return $tahun >= 2000 && $tahun <= $maxTahun ? $tahun : null;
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

    private function getTahunOptions(?int $selectedTahun): array
    {
        $currentYear = (int) date('Y');
        $years = range($currentYear + 1, $currentYear - 5);

        if ($selectedTahun) {
            $years[] = $selectedTahun;
        }

        $years = array_values(array_unique($years));
        rsort($years);

        return $years;
    }

    private function buildStatistik(array $penilaian): array
    {
        $total = count($penilaian);
        $nilaiList = [];
        $latest = $penilaian[0] ?? null;

        foreach ($penilaian as $row) {
            if (isset($row['nilai_akhir']) && $row['nilai_akhir'] !== null && $row['nilai_akhir'] !== '') {
                $nilaiList[] = (float) $row['nilai_akhir'];
            }
        }

        return [
            'total' => $total,
            'rata_rata' => count($nilaiList) > 0 ? round(array_sum($nilaiList) / count($nilaiList), 2) : 0,
            'nilai_terakhir' => $latest['nilai_akhir'] ?? null,
            'grade_terakhir' => $latest['grade'] ?? '-',
        ];
    }
}
