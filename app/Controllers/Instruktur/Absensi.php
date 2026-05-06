<?php

namespace App\Controllers\Instruktur;

use App\Controllers\BaseController;
use App\Models\JadwalModel;
use App\Models\KelasPesertaModel;
use App\Models\AbsensiModel;

class Absensi extends BaseController
{
    protected $jadwalModel;
    protected $kelasPesertaModel;
    protected $absensiModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->kelasPesertaModel = new KelasPesertaModel();
        $this->absensiModel = new AbsensiModel();
    }

    /**
     * Halaman daftar kelas instruktur
     */
    public function index()
    {
        // Ambil ID instruktur dari session
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil daftar jadwal/kelas instruktur
        $data['jadwal_list'] = $this->jadwalModel->getJadwalByInstruktur($instrukturId);
        $data['title'] = 'Absensi Peserta';

        return view('instruktur/absensi/index', $data);
    }

    /**
     * Halaman input absensi untuk kelas tertentu
     */
    public function input($jadwalId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validasi akses instruktur ke jadwal ini
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return redirect()->to('/instruktur/absensi')->with('error', 'Akses ditolak');
        }

        // Ambil tanggal dari parameter atau gunakan hari ini
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        // Ambil daftar peserta di kelas ini
        $pesertaList = $this->kelasPesertaModel->getPesertaByJadwal($jadwalId);

        // Ambil data absensi yang sudah ada untuk tanggal ini
        $absensiList = $this->absensiModel->getAbsensiByJadwalAndDate($jadwalId, $tanggal);
        
        // Gabungkan data peserta dengan data absensi
        $absensiData = [];
        foreach ($pesertaList as $peserta) {
            $absensi = null;
            foreach ($absensiList as $abs) {
                if ($abs['kelas_peserta_id'] == $peserta['id']) {
                    $absensi = $abs;
                    break;
                }
            }
            
            $absensiData[] = [
                'kelas_peserta_id' => $peserta['id'],
                'nama_lengkap'     => $peserta['nama_lengkap'],
                'email'            => $peserta['email'],
                'foto'             => $peserta['foto'],
                'status_kehadiran' => $absensi['status_kehadiran'] ?? 'hadir',
                'keterangan'       => $absensi['keterangan'] ?? '',
                'lampiran'         => $absensi['lampiran'] ?? '',
                'waktu_absensi'    => $absensi['waktu_absensi'] ?? date('H:i:s'),
            ];
        }

        $data = [
            'title'         => 'Input Absensi',
            'jadwal'        => $jadwal,
            'tanggal'       => $tanggal,
            'absensi_data'  => $absensiData,
            'jadwal_id'     => $jadwalId,
        ];

        return view('instruktur/absensi/input', $data);
    }

    /**
     * Simpan absensi
     */
    public function simpan()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $jadwalId = $this->request->getPost('jadwal_id');
        $tanggal = $this->request->getPost('tanggal');
        $absensiData = $this->request->getPost('absensi');

        // Validasi
        if (!$jadwalId || !$tanggal || !$absensiData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap']);
        }

        // Validasi akses instruktur
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        // Proses upload lampiran jika ada
        $dataToSave = [];
        foreach ($absensiData as $data) {
            $lampiranPath = null;
            
            // Cek apakah ada file lampiran
            $fileKey = 'lampiran_' . $data['kelas_peserta_id'];
            $file = $this->request->getFile($fileKey);
            
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads/absensi', $newName);
                $lampiranPath = $newName;
            }

            $dataToSave[] = [
                'kelas_peserta_id' => $data['kelas_peserta_id'],
                'status_kehadiran' => $data['status_kehadiran'],
                'keterangan'       => $data['keterangan'] ?? null,
                'lampiran'         => $lampiranPath,
                'waktu_absensi'    => $data['waktu_absensi'] ?? date('H:i:s'),
            ];
        }

        // Simpan absensi massal
        $result = $this->absensiModel->inputAbsensiMassal($jadwalId, $tanggal, $dataToSave, $instrukturId);

        if ($result) {
            return redirect()->to('/instruktur/absensi/input/' . $jadwalId . '?tanggal=' . $tanggal)
                           ->with('success', 'Absensi berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan absensi');
        }
    }

    /**
     * Halaman rekap absensi
     */
    public function rekap($jadwalId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Validasi akses
        $jadwal = $this->jadwalModel->find($jadwalId);
        if (!$jadwal || $jadwal['instruktur_id'] != $instrukturId) {
            return redirect()->to('/instruktur/absensi')->with('error', 'Akses ditolak');
        }

        // Ambil bulan dan tahun dari parameter
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // Ambil daftar peserta
        $pesertaList = $this->kelasPesertaModel->getPesertaByJadwal($jadwalId);

        // Ambil rekap absensi untuk setiap peserta
        $rekapData = [];
        foreach ($pesertaList as $peserta) {
            $statistik = $this->absensiModel->getStatistikKehadiran($peserta['id'], $bulan, $tahun);
            $rekapData[] = [
                'nama_lengkap' => $peserta['nama_lengkap'],
                'email'        => $peserta['email'],
                'foto'         => $peserta['foto'],
                'statistik'    => $statistik,
            ];
        }

        $data = [
            'title'       => 'Rekap Absensi',
            'jadwal'      => $jadwal,
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'rekap_data'  => $rekapData,
            'jadwal_id'   => $jadwalId,
        ];

        return view('instruktur/absensi/rekap', $data);
    }

    /**
     * Halaman riwayat absensi per peserta
     */
    public function riwayat($kelasPesertaId)
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil detail kelas peserta
        $kelasPeserta = $this->kelasPesertaModel->getDetailKelasPeserta($kelasPesertaId);
        
        if (!$kelasPeserta) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        // Ambil bulan dan tahun dari parameter
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        // Ambil riwayat absensi
        $riwayatAbsensi = $this->absensiModel->getRekapAbsensiPeserta($kelasPesertaId, $bulan, $tahun);
        
        // Ambil statistik
        $statistik = $this->absensiModel->getStatistikKehadiran($kelasPesertaId, $bulan, $tahun);

        $data = [
            'title'           => 'Riwayat Absensi Peserta',
            'kelas_peserta'   => $kelasPeserta,
            'riwayat_absensi' => $riwayatAbsensi,
            'statistik'       => $statistik,
            'bulan'           => $bulan,
            'tahun'           => $tahun,
        ];

        return view('instruktur/absensi/riwayat', $data);
    }

    /**
     * Upload lampiran absensi
     */
    public function uploadLampiran()
    {
        $file = $this->request->getFile('lampiran');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $validationRule = [
                'lampiran' => [
                    'rules' => 'uploaded[lampiran]|max_size[lampiran,2048]|ext_in[lampiran,pdf,jpg,jpeg,png,doc,docx]',
                ],
            ];

            if (!$this->validate($validationRule)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $this->validator->getErrors()
                ]);
            }

            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/absensi', $newName);

            return $this->response->setJSON([
                'success'  => true,
                'filename' => $newName,
                'message'  => 'File berhasil diupload'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tidak ada file yang diupload'
        ]);
    }
}
