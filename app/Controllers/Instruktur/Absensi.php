<?php

namespace App\Controllers\Instruktur;

use App\Controllers\BaseController;
use App\Models\InstrukturModel;
use App\Models\JadwalModel;
use App\Models\KelasPesertaModel;
use App\Models\AbsensiModel;

class Absensi extends BaseController
{
    protected $jadwalModel;
    protected $kelasPesertaModel;
    protected $absensiModel;
    protected $instrukturModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
        $this->kelasPesertaModel = new KelasPesertaModel();
        $this->absensiModel = new AbsensiModel();
        $this->instrukturModel = new InstrukturModel();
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $data['jadwal_list'] = $this->jadwalModel->getJadwalByLokasiInstruktur($lokasiInstruktur);
        $data['lokasi_instruktur'] = $this->formatLokasi($lokasiInstruktur);
        $data['title'] = 'Absensi Peserta';
        $data['active'] = 'absensi';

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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $jadwal = $this->jadwalModel->getJadwalForLokasi($jadwalId, $lokasiInstruktur);
        if (!$jadwal) {
            return redirect()->to('/instruktur/absensi')->with('error', 'Akses ditolak');
        }

        // Ambil tanggal dari parameter atau gunakan hari ini
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $pesertaList = $this->kelasPesertaModel->getPesertaByJadwalAndLokasi($jadwalId, $lokasiInstruktur);

        // Ambil data absensi yang sudah ada untuk tanggal ini
        $absensiList = $this->absensiModel->getAbsensiByJadwalAndDate($jadwalId, $tanggal);
        // Validasi hanya berdasarkan tanggal_absensi: jika tanggal sudah diinput, form dikunci.
        $sudahAbsen = $this->absensiModel->isAbsensiSudahDiinput($tanggal, $instrukturId);
        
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
            'active'        => 'absensi_input',
            'jadwal'        => $jadwal,
            'tanggal'       => $tanggal,
            'absensi_data'  => $absensiData,
            'jadwal_id'     => $jadwalId,
            'sudah_absen'   => $sudahAbsen,
            'lokasi_instruktur' => $this->formatLokasi($lokasiInstruktur),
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return $this->response->setJSON(['success' => false, 'message' => 'Lokasi instruktur belum diatur oleh admin']);
        }

        $jadwal = $this->jadwalModel->getJadwalForLokasi($jadwalId, $lokasiInstruktur);
        if (!$jadwal) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        // Cegah input ulang pada tanggal yang absensinya sudah pernah diinput
        // Validasi hanya berdasarkan tanggal_absensi: jika tanggal sama maka tidak bisa diinput.
        if ($this->absensiModel->isAbsensiSudahDiinput($tanggal, $instrukturId)) {
            return redirect()->to('/instruktur/absensi/input/' . $jadwalId . '?tanggal=' . $tanggal)
                           ->with('error', 'Absensi untuk tanggal ' . date('d/m/Y', strtotime($tanggal)) . ' sudah diinput dan tidak dapat diinput ulang.');
        }

        $pesertaList = $this->kelasPesertaModel->getPesertaByJadwalAndLokasi($jadwalId, $lokasiInstruktur);
        $allowedKelasIds = array_flip(array_map('strval', array_column($pesertaList, 'id')));

        // Proses upload lampiran jika ada
        $dataToSave = [];
        foreach ($absensiData as $data) {
            $kelasPesertaId = (string) ($data['kelas_peserta_id'] ?? '');
            if (!isset($allowedKelasIds[$kelasPesertaId])) {
                return $this->response->setJSON(['success' => false, 'message' => 'Akses peserta tidak sesuai lokasi instruktur']);
            }

            $lampiranPath = null;
            
            // Cek apakah ada file lampiran
            $fileKey = 'lampiran_' . $kelasPesertaId;
            $file = $this->request->getFile($fileKey);
            
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads/absensi', $newName);
                $lampiranPath = $newName;
            }

            $dataToSave[] = [
                'kelas_peserta_id' => $kelasPesertaId,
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $jadwal = $this->jadwalModel->getJadwalForLokasi($jadwalId, $lokasiInstruktur);
        if (!$jadwal) {
            return redirect()->to('/instruktur/absensi')->with('error', 'Akses ditolak');
        }

        // Ambil bulan dan tahun dari parameter
        $bulan = $this->request->getGet('bulan') ?? date('n');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $pesertaList = $this->kelasPesertaModel->getPesertaByJadwalAndLokasi($jadwalId, $lokasiInstruktur);

        // Ambil rekap absensi untuk setiap peserta
        $rekapData = [];
        foreach ($pesertaList as $peserta) {
            $statistik = $this->absensiModel->getStatistikKehadiran($peserta['id'], $bulan, $tahun);
            $rekapData[] = [
                'kelas_peserta_id' => $peserta['id'],
                'nama_lengkap' => $peserta['nama_lengkap'],
                'email'        => $peserta['email'],
                'foto'         => $peserta['foto'],
                'statistik'    => $statistik,
            ];
        }

        $data = [
            'title'       => 'Rekap Absensi',
            'active'      => 'absensi_rekap',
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

        $lokasiInstruktur = $this->getLokasiInstruktur($instrukturId);
        if (!$lokasiInstruktur) {
            return redirect()->to('/instruktur/dashboard')->with('error', 'Lokasi instruktur belum diatur oleh admin');
        }

        $kelasPeserta = $this->kelasPesertaModel->getDetailKelasPesertaByLokasi($kelasPesertaId, $lokasiInstruktur);
        
        if (!$kelasPeserta) {
            return redirect()->back()->with('error', 'Data tidak ditemukan atau akses ditolak');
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
            'active'          => 'absensi_rekap',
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

    private function getLokasiInstruktur($instrukturId): ?string
    {
        return $this->instrukturModel->getLokasiById($instrukturId);
    }

    private function formatLokasi(string $lokasi): string
    {
        return ucwords(str_replace('_', ' ', $lokasi));
    }
}
