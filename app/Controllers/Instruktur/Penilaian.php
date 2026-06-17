<?php

namespace App\Controllers\Instruktur;

use App\Controllers\BaseController;
use App\Models\InstrukturModel;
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
    protected $instrukturModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->kelasPesertaModel = new KelasPesertaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->absensiModel = new AbsensiModel();
        $this->instrukturModel = new InstrukturModel();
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $currentMonth = date('n');
        $currentYear = date('Y');
        $pesertaList = $this->kelasPesertaModel->getPesertaAktifForPenilaianByLokasi(
            $lokasiInstruktur,
            (int) $currentMonth,
            (int) $currentYear
        );

        return view('instruktur/penilaian/index', [
            'title' => 'Penilaian Bulanan',
            'active' => 'penilaian',
            'peserta_list' => $pesertaList,
            'lokasi_instruktur' => $this->formatLokasi($lokasiInstruktur),
        ]);
    }

    /**
     * Halaman pilih periode penilaian
     */
    public function pilihPeriode($kelasPesertaId)
    {
        $instrukturId = session()->get('instruktur_id');

        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $kelasPeserta = $this->kelasPesertaModel->getDetailKelasPesertaByLokasi($kelasPesertaId, $lokasiInstruktur);

        if (!$kelasPeserta) {
            return redirect()->to('/instruktur/penilaian')->with('error', 'Akses ditolak');
        }

        $peserta = $this->formatPesertaForView($kelasPeserta);

        return view('instruktur/penilaian/pilih_periode', [
            'title' => 'Pilih Periode Penilaian',
            'active' => 'penilaian',
            'peserta' => $peserta,
        ]);
    }

    /**
     * Halaman input penilaian untuk kelas tertentu
     */
    public function input($kelasPesertaId)
    {
        $instrukturId = session()->get('instruktur_id');

        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $kelasPeserta = $this->kelasPesertaModel->getDetailKelasPesertaByLokasi($kelasPesertaId, $lokasiInstruktur);

        if (!$kelasPeserta) {
            return redirect()->to('/instruktur/penilaian')->with('error', 'Akses ditolak');
        }

        $peserta = $this->formatPesertaForView($kelasPeserta);

        $bulan = (int) ($this->request->getGet('bulan') ?? date('n'));
        $tahun = (int) ($this->request->getGet('tahun') ?? date('Y'));
        $penilaian = $this->penilaianModel->getPenilaianByKelasPesertaAndPeriode($kelasPesertaId, $bulan, $tahun);

        $data = [
            'title' => 'Input Penilaian',
            'active' => 'penilaian',
            'peserta' => $peserta,
            'penilaian' => $penilaian,
            'kelas_peserta_id' => $kelasPesertaId,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => $this->penilaianModel->getNamaBulan($bulan),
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
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $kelasPesertaId = $this->request->getPost('kelas_peserta_id');
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->back()->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $kelasPeserta = $this->kelasPesertaModel->getDetailKelasPesertaByLokasi($kelasPesertaId, $lokasiInstruktur);

        if (!$kelasPeserta) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        // Cek apakah penilaian sudah ada
        $existing = $this->penilaianModel
            ->where('kelas_peserta_id', $kelasPesertaId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if ($existing && ($existing['status'] ?? 'draft') === 'final') {
            return redirect()->back()->with('error', 'Penilaian sudah final dan tidak bisa diedit ulang oleh instruktur.');
        }

        $status = 'draft';
        $lampiran = $this->uploadLampiranPenilaian();

        if ($lampiran === false) {
            return redirect()->back()->withInput()->with('error', 'Lampiran harus berupa PDF, gambar, dokumen, atau Excel maksimal 5MB.');
        }

        // Hanya hasil tes mentah yang disimpan; nilai dihitung otomatis di model
        // (server-side, berdasarkan jenis kelamin peserta).
        $data = [
            'kelas_peserta_id' => $kelasPesertaId,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'lari' => $this->intPost('lari'),
            'pull_up' => $this->intPost('pull_up'),
            'chinning' => $this->intPost('chinning'),
            'sit_up' => $this->intPost('sit_up'),
            'push_up' => $this->intPost('push_up'),
            'shuttle_run' => $this->decimalPost('shuttle_run'),
            'renang' => $this->decimalPost('renang'),
            'catatan_instruktur' => $this->request->getPost('catatan_instruktur'),
            'dinilai_oleh' => $instrukturId,
            'status' => $status,
        ];

        if ($lampiran !== null) {
            $data['lampiran'] = $lampiran;
        }

        if ($existing) {
            $this->penilaianModel->update($existing['id'], $data);
        } else {
            $this->penilaianModel->insert($data);
        }

        return redirect()->to('/instruktur/penilaian/input/' . $kelasPesertaId . '?bulan=' . $bulan . '&tahun=' . $tahun)
            ->with('success', 'Penilaian berhasil disimpan sebagai draft dan menunggu finalisasi admin.');
    }

    /**
     * AJAX: hitung preview nilai dari hasil tes tanpa menyimpan.
     */
    public function hitungNilai()
    {
        $instrukturId = session()->get('instruktur_id');
        if (!$instrukturId) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $kelasPesertaId = (int) $this->request->getPost('kelas_peserta_id');
        if (!$kelasPesertaId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap']);
        }

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur || !$this->kelasPesertaModel->getDetailKelasPesertaByLokasi($kelasPesertaId, $lokasiInstruktur)) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $hasil = [
            'lari' => $this->intPost('lari'),
            'pull_up' => $this->intPost('pull_up'),
            'chinning' => $this->intPost('chinning'),
            'sit_up' => $this->intPost('sit_up'),
            'push_up' => $this->intPost('push_up'),
            'shuttle_run' => $this->decimalPost('shuttle_run'),
            'renang' => $this->decimalPost('renang'),
        ];

        $nilai = $this->penilaianModel->previewNilai($kelasPesertaId, $hasil);

        return $this->response->setJSON([
            'success' => true,
            'nilai' => $nilai,
            'csrf' => csrf_hash(),
        ]);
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        if (!$this->kelasPesertaModel->getDetailKelasPesertaByLokasi($penilaian['kelas_peserta_id'], $lokasiInstruktur)) {
            return redirect()->back()->with('error', 'Akses ditolak');
        }

        $data = [
            'title' => 'Detail Penilaian',
            'penilaian' => $penilaian,
        ];

        return view('instruktur/penilaian/detail', $data);
    }

    /**
     * Finalisasi penilaian (ubah status menjadi final)
     */
    public function finalisasi($penilaianId)
    {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Finalisasi penilaian hanya bisa dilakukan oleh admin.'
        ]);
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $jadwal = $this->jadwalModel->getJadwalForLokasi($jadwalId, $lokasiInstruktur);
        if (!$jadwal) {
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
            'title' => 'Statistik Penilaian Kelas',
            'jadwal' => $jadwal,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_bulan' => $this->penilaianModel->getNamaBulan($bulan),
            'statistik' => $statistik,
            'penilaian_list' => $penilaianList,
            'jadwal_id' => $jadwalId,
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
            $uploadPath = FCPATH . 'uploads/penilaian';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file->move($uploadPath, $newName);

            return $this->response->setJSON([
                'success' => true,
                'filename' => $newName,
                'message' => 'Modul berhasil diupload'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tidak ada file yang diupload'
        ]);
    }

    private function decimalPost(string $field): ?float
    {
        $value = $this->request->getPost($field);

        if ($value === null || $value === '') {
            return null;
        }

        return (float) str_replace(',', '.', (string) $value);
    }

    private function intPost(string $field): ?int
    {
        $value = $this->request->getPost($field);

        if ($value === null || $value === '') {
            return null;
        }

        return (int) round((float) str_replace(',', '.', (string) $value));
    }

    private function uploadLampiranPenilaian()
    {
        $file = $this->request->getFile('lampiran');

        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (!$file->isValid() || $file->hasMoved()) {
            return false;
        }

        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'];
        if ($file->getSizeByUnit('kb') > 5120 || !in_array(strtolower($file->getExtension()), $allowedExtensions, true)) {
            return false;
        }

        $uploadPath = FCPATH . 'uploads/penilaian';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $fileName = $file->getRandomName();
        $file->move($uploadPath, $fileName);

        return $fileName;
    }

    private function getLokasiInstruktur($instrukturId): ?string
    {
        return $this->instrukturModel->getLokasiById($instrukturId);
    }

    private function formatLokasi(string $lokasi): string
    {
        return ucwords(str_replace('_', ' ', $lokasi));
    }

    private function formatPesertaForView(array $kelasPeserta): array
    {
        return [
            'kelas_peserta_id' => $kelasPeserta['id'],
            'nama_lengkap' => $kelasPeserta['nama_peserta'] ?? '',
            'email' => $kelasPeserta['email'] ?? '',
            'foto' => $kelasPeserta['foto'] ?? '',
            'jenis_kelamin' => $kelasPeserta['jenis_kelamin'] ?? '',
            'hari' => $kelasPeserta['hari'] ?? '',
            'lokasi' => ($kelasPeserta['lokasi_pelatihan'] ?? '') ?: ($kelasPeserta['lokasi'] ?? ''),
        ];
    }
}
