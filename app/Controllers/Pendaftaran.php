<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PendaftaranModel;

class Pendaftaran extends BaseController
{
    protected $pendaftaranModel;
    
    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
    }

    // Halaman form pendaftaran untuk calon peserta
    public function index()
    {
        $data = [
            'title' => 'Pendaftaran Peserta Baru'
        ];
        
        return view('pendaftaran/form', $data);
    }

    // Proses submit pendaftaran
    public function submit()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        
        $rules = [
            'nama_lengkap'  => 'required|min_length[3]',
            'email'         => 'required|valid_email|is_unique[pendaftaran.email]',
            'no_telepon'    => 'required|min_length[10]',
            'no_telepon_wali_murid' => 'permit_empty|min_length[10]|max_length[20]',
            'tanggal_lahir' => 'required|valid_date',
            'jenis_kelamin' => 'required|in_list[L,P]',
            'lokasi'        => 'required|in_list[palembang,jambi,bengkulu,bangka_belitung]',
            'alamat'        => 'required',
            'catatan_riwayat_penyakit' => 'permit_empty|max_length[1000]',
            'foto'          => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Mapping nomor WhatsApp per lokasi
        $whatsappNumbers = [
            'palembang' => [
                'numbers' => ['+6288286582842', '+6288286582842'],
                'name' => 'Palembang'
            ],
            'bangka_belitung' => [
                'numbers' => ['+6287788065618'],
                'name' => 'Bangka Belitung'
            ],
            'jambi' => [
                'numbers' => ['+6289657335371', '+6283802494993'],
                'name' => 'Jambi'
            ],
            'bengkulu' => [
                'numbers' => ['+6282179793758'],
                'name' => 'Bengkulu'
            ]
        ];

        // Handle file upload
        $fotoFile = $this->request->getFile('foto');
        $fotoName = '';
        
        if ($fotoFile && $fotoFile->isValid() && !$fotoFile->hasMoved()) {
            // Create directory if not exists
            $uploadPath = FCPATH . 'uploads/pendaftaran';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Generate unique filename
            $fotoName = $fotoFile->getRandomName();
            // Move file to uploads/pendaftaran folder
            $fotoFile->move($uploadPath, $fotoName);
        }

        // Get data from form
        $namaLengkap = $this->request->getPost('nama_lengkap');
        $email = $this->request->getPost('email');
        $noTelepon = $this->request->getPost('no_telepon');
        $noTeleponWaliMurid = trim((string) $this->request->getPost('no_telepon_wali_murid'));
        $tanggalLahir = $this->request->getPost('tanggal_lahir');
        $jenisKelamin = $this->request->getPost('jenis_kelamin');
        $jenisKelaminText = $jenisKelamin == 'L' ? 'Laki-laki' : 'Perempuan';
        $lokasi = $this->request->getPost('lokasi');
        $alamat = $this->request->getPost('alamat');
        $catatanRiwayatPenyakit = trim((string) $this->request->getPost('catatan_riwayat_penyakit'));

        // Save to database
        $dataPendaftaran = [
            'nama_lengkap' => $namaLengkap,
            'email' => $email,
            'no_telepon' => $noTelepon,
            'no_telepon_wali_murid' => $noTeleponWaliMurid !== '' ? $noTeleponWaliMurid : null,
            'tanggal_lahir' => $tanggalLahir,
            'jenis_kelamin' => $jenisKelamin,
            'lokasi' => $lokasi,
            'alamat' => $alamat,
            'catatan_riwayat_penyakit' => $catatanRiwayatPenyakit !== '' ? $catatanRiwayatPenyakit : null,
            'foto' => $fotoName,
            'status_verifikasi' => 'pending'
        ];

        if (!$this->pendaftaranModel->insert($dataPendaftaran)) {
            // If save failed, delete uploaded file
            if ($fotoName && file_exists(FCPATH . 'uploads/pendaftaran/' . $fotoName)) {
                unlink(FCPATH . 'uploads/pendaftaran/' . $fotoName);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data pendaftaran. Silakan coba lagi.');
        }

        // Get WhatsApp number for selected location (use first number if multiple)
        $waData = $whatsappNumbers[$lokasi];
        $waNumber = $waData['numbers'][0];
        $lokasiName = $waData['name'];

        // Create WhatsApp message
        $message = "*PENDAFTARAN PESERTA BARU*\n\n";
        $message .= "Saya ingin mendaftar program pelatihan dengan data sebagai berikut:\n\n";
        $message .= "👤 Nama: {$namaLengkap}\n";
        $message .= "📧 Email: {$email}\n";
        $message .= "📱 No. Telepon: {$noTelepon}\n";
        if ($noTeleponWaliMurid !== '') {
            $message .= "☎️ No. Telepon Wali Murid: {$noTeleponWaliMurid}\n";
        }
        $message .= "🎂 Tanggal Lahir: {$tanggalLahir}\n";
        $message .= "⚥ Jenis Kelamin: {$jenisKelaminText}\n";
        $message .= "📍 Lokasi: {$lokasiName}\n";
        $message .= "🏠 Alamat: {$alamat}\n\n";
        if ($catatanRiwayatPenyakit !== '') {
            $message .= "🩺 Catatan Riwayat Penyakit: {$catatanRiwayatPenyakit}\n\n";
        }
        $message .= "Mohon bantuannya untuk proses pendaftaran selanjutnya. Terima kasih.";

        // URL encode the message
        $encodedMessage = urlencode($message);

        // Create WhatsApp URL
        $whatsappUrl = "https://wa.me/{$waNumber}?text={$encodedMessage}";

        // Redirect to success page with WhatsApp URL
        return redirect()->to('pendaftaran/sukses')->with('whatsapp_url', $whatsappUrl)->with('nama', $namaLengkap);
    }

    // Halaman sukses pendaftaran
    public function sukses()
    {
        $data = [
            'title' => 'Pendaftaran Berhasil'
        ];
        
        return view('pendaftaran/sukses', $data);
    }
}
