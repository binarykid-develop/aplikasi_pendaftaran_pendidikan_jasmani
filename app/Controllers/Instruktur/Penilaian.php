<?php

namespace App\Controllers\Instruktur;

use App\Controllers\BaseController;
use App\Models\JadwalModel;
use App\Models\KelasPesertaModel;
use App\Models\PenilaianModel;
use App\Models\AbsensiModel;

class Penilaian extends BaseController
{
    protected $jadwalModel;
    protected $kelasPesertaModel;
    protected $penilaianModel;
    protected $absensiModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->kelasPesertaModel = new KelasPesertaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->absensiModel = new AbsensiModel();
    }

    /**
     * Halaman daftar kelas untuk penilaian
     */
    public function index()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil daftar jadwal/kelas instruktur
        $data['jadwal_list'] = $this->jadwalModel->getJadwalByInstruktur($instrukturId);
        $data['title'] = 'Penilaian Bulanan Peserta';

        return view('instruktur/penilaian/index', $data);
    }

    /**
     * Halaman pilih periode penilaian
     */
    public function pilihPeriode($jadwalId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validasi akses
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return redirect()->to('/instruktur/penilaian')->with('error', 'Akses ditolak');
        }

        $data = [
            'title'     => 'Pilih Periode Penilaian',
            'jadwal'    => $jadwal,
            'jadwal_id' => $jadwalId,
        ];

        return view('instruktur/penilaian/pilih_periode', $data);
    }

    /**
     * Halaman input penilaian untuk kelas tertentu
     */
    public function input($jadwalId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validasi akses
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return redirect()->to('/instruktur/penilaian')->with('error', 'Akses ditolak');
        }

        // Ambil bulan dan tahun dari parameter
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Ambil daftar peserta di kelas ini
        $pesertaList = $this->kelasPesertaModel->getPesertaByJadwal($jadwalId);

        // Ambil data penilaian yang sudah ada untuk periode ini
        $penilaianList = $this->penilaianModel->getPenilaianByJadwalAndPeriode($jadwalId, $bulan, $tahun);

        // Gabungkan data peserta dengan data penilaian
        $penilaianData = [];
        foreach ($pesertaList as $peserta) {
            $penilaian = null;
            foreach ($penilaianList as $nilai) {
                if ($nilai['kelas_peserta_id'] == $peserta['id']) {
                    $penilaian = $nilai;
                    break;
                }
            }

            // Ambil statistik kehadiran untuk periode ini
            $statistikAbsensi = $this->absensiModel->getStatistikKehadiran($peserta['id'], $bulan, $tahun);

            $penilaianData[] = [
                'kelas_peserta_id'     => $peserta['id'],
                'nama_lengkap'         => $peserta['nama_lengkap'],
                'email'                => $peserta['email'],
                'foto'                 => $peserta['foto'],
                'nilai_fisik'          => $penilaian['nilai_fisik'] ?? '',
                'nilai_teknik'         => $penilaian['nilai_teknik'] ?? '',
                'nilai_kedisiplinan'   => $penilaian['nilai_kedisiplinan'] ?? '',
                'nilai_kerjasama'      => $penilaian['nilai_kerjasama'] ?? '',
                'nilai_sikap'          => $penilaian['nilai_sikap'] ?? '',
                'nilai_rata_rata'      => $penilaian['nilai_rata_rata'] ?? '',
                'grade'                => $penilaian['grade'] ?? '',
                'catatan_instruktur'   => $penilaian['catatan_instruktur'] ?? '',
                'lampiran_modul'       => $penilaian['lampiran_modul'] ?? '',
                'status'               => $penilaian['status'] ?? 'draft',
                'penilaian_id'         => $penilaian['id'] ?? null,
                'statistik_absensi'    => $statistikAbsensi,
            ];
        }

        $data = [
            'title'           => 'Input Penilaian Bulanan',
            'jadwal'          => $jadwal,
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'nama_bulan'      => $this->penilaianModel->getNamaBulan($bulan),
            'penilaian_data'  => $penilaianData,
            'jadwal_id'       => $jadwalId,
        ];

        return view('instruktur/penilaian/input', $data);
    }

    /**
     * Simpan penilaian
     */
    public function simpan()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Unauthorized');
        }

        $jadwalId = $this->request->getPost('jadwal_id');
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');
        $penilaianData = $this->request->getPost('penilaian');

        // Validasi
        if (!$jadwalId || !$bulan || !$tahun || !$penilaianData) {
            return redirect()->back()->with('error', 'Data tidak lengkap');
        }

        // Validasi akses
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($penilaianData as $data) {
                // Proses upload modul jika ada
                $modulPath = null;
                $fileKey = 'modul_' . $data['kelas_peserta_id'];
                $file = $this->request->getFile($fileKey);
                
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/modul_penilaian', $newName);
                    $modulPath = $newName;
                }

                // Cek apakah sudah ada penilaian
                $existing = $this->penilaianModel->getPenilaianByKelasPesertaAndPeriode(
                    $data['kelas_peserta_id'],
                    $bulan,
                    $tahun
                );

                $saveData = [
                    'kelas_peserta_id'   => $data['kelas_peserta_id'],
                    'bulan'              => $bulan,
                    'tahun'              => $tahun,
                    'nilai_fisik'        => $data['nilai_fisik'] ?: null,
                    'nilai_teknik'       => $data['nilai_teknik'] ?: null,
                    'nilai_kedisiplinan' => $data['nilai_kedisiplinan'] ?: null,
                    'nilai_kerjasama'    => $data['nilai_kerjasama'] ?: null,
                    'nilai_sikap'        => $data['nilai_sikap'] ?: null,
                    'catatan_instruktur' => $data['catatan_instruktur'] ?? null,
                    'dinilai_oleh'       => $instrukturId,
                    'status'             => $data['status'] ?? 'draft',
                ];

                if ($modulPath) {
                    $saveData['lampiran_modul'] = $modulPath;
                }

                if ($existing) {
                    // Update
                    $this->penilaianModel->update($existing['id'], $saveData);
                } else {
                    // Insert
                    $this->penilaianModel->insert($saveData);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal menyimpan penilaian');
            }

            return redirect()->to('/instruktur/penilaian/input/' . $jadwalId . '?bulan=' . $bulan . '&tahun=' . $tahun)
                           ->with('success', 'Penilaian berhasil disimpan');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Detail penilaian peserta
     */
    public function detail($penilaianId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil detail penilaian
        $penilaian = $this->penilaianModel->getPenilaianWithDetails($penilaianId);
        
        if (!$penilaian) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // Validasi akses
        if ($penilaian['dinilai_oleh'] != $instrukturId) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $data = [
            'title'     => 'Detail Penilaian',
            'penilaian' => $penilaian,
        ];

        return view('instruktur/penilaian/detail', $data);
    }

    /**
     * Finalisasi penilaian (ubah status menjadi final)
     */
    public function finalisasi($penilaianId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $penilaian = $this->penilaianModel->find($penilaianId);
        
        if (!$penilaian) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        // Validasi akses
        if ($penilaian['dinilai_oleh'] != $instrukturId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $result = $this->penilaianModel->finalisasiPenilaian($penilaianId);

        if ($result) {
            return $this->response->setJSON(['success' => true, 'message' => 'Penilaian berhasil difinalisasi']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal memfinalisasi penilaian']);
        }
    }

    /**
     * Halaman statistik penilaian kelas
     */
    public function statistik($jadwalId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validasi akses
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return redirect()->to('/instruktur/penilaian')->with('error', 'Akses ditolak');
        }

        // Ambil bulan dan tahun dari parameter
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Ambil statistik penilaian kelas
        $statistik = $this->penilaianModel->getStatistikPenilaianKelas($jadwalId, $bulan, $tahun);

        // Ambil daftar penilaian
        $penilaianList = $this->penilaianModel->getPenilaianByJadwalAndPeriode($jadwalId, $bulan, $tahun);

        $data = [
            'title'          => 'Statistik Penilaian Kelas',
            'jadwal'         => $jadwal,
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'nama_bulan'     => $this->penilaianModel->getNamaBulan($bulan),
            'statistik'      => $statistik,
            'penilaian_list' => $penilaianList,
            'jadwal_id'      => $jadwalId,
        ];

        return view('instruktur/penilaian/statistik', $data);
    }

    /**
     * Upload modul penilaian
     */
    public function uploadModul()
    {
        $file = $this->request->getFile('modul');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $validationRule = [
                'modul' => [
                    'rules' => 'uploaded[modul]|max_size[modul,5120]|ext_in[modul,pdf,doc,docx,xls,xlsx]',
                ],
            ];

            if (!$this->validate($validationRule)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $this->validator->getErrors()
                ]);
            }

            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/modul_penilaian', $newName);

            return $this->response->setJSON([
                'success'  => true,
                'filename' => $newName,
                'message'  => 'Modul berhasil diupload'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tidak ada file yang diupload'
        ]);
    }
}
