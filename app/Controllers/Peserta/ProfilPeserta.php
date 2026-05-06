<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\PesertaModel;

class ProfilPeserta extends BaseController
{
    protected $pesertaModel;
    
    public function __construct()
    {
        $this->pesertaModel = new PesertaModel();
    }

    // Halaman profil peserta
    public function index()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $peserta = $this->pesertaModel->find(session()->get('peserta_id'));

        $data = [
            'title'   => 'Profil Saya',
            'peserta' => $peserta
        ];
        
        return view('peserta/profil', $data);
    }

    // Update profil
    public function update()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $pesertaId = session()->get('peserta_id');
        
        // Validasi
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[255]',
            'email'        => 'required|valid_email',
            'no_telepon'   => 'required|min_length[10]|max_length[20]',
            'tanggal_lahir' => 'permit_empty|valid_date',
            'jenis_kelamin' => 'permit_empty|in_list[L,P]',
            'alamat'       => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Data update
        $dataUpdate = [
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'email'         => $this->request->getPost('email'),
            'no_telepon'    => $this->request->getPost('no_telepon'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => $this->request->getPost('alamat')
        ];

        // Update profil
        if ($this->pesertaModel->update($pesertaId, $dataUpdate)) {
            // Update session nama
            session()->set('peserta_nama', $dataUpdate['nama_lengkap']);
            session()->set('peserta_email', $dataUpdate['email']);
            
            return redirect()->to('/peserta/profil')->with('success', 'Profil berhasil diperbarui');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil');
        }
    }

    // Update password
    public function updatePassword()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $pesertaId = session()->get('peserta_id');
        
        // Validasi
        $rules = [
            'password_lama'  => 'required',
            'password_baru'  => 'required|min_length[6]',
            'konfirmasi_password' => 'required|matches[password_baru]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error_password', $this->validator->getErrors());
        }

        // Cek password lama
        $peserta = $this->pesertaModel->find($pesertaId);
        
        if (!password_verify($this->request->getPost('password_lama'), $peserta['password'])) {
            // Cek jika password masih plain text
            if ($peserta['password'] !== $this->request->getPost('password_lama')) {
                return redirect()->back()->with('error_password', ['password_lama' => 'Password lama tidak sesuai']);
            }
        }

        // Update password
        $dataUpdate = [
            'password' => $this->request->getPost('password_baru')
        ];

        if ($this->pesertaModel->update($pesertaId, $dataUpdate)) {
            return redirect()->to('/peserta/profil')->with('success', 'Password berhasil diubah');
        } else {
            return redirect()->back()->with('error_password', ['general' => 'Gagal mengubah password']);
        }
    }

    // Update foto profil
    public function updateFoto()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        $pesertaId = session()->get('peserta_id');
        
        // Validasi file
        $rules = [
            'foto' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'File tidak valid. Pastikan file adalah gambar dan maksimal 2MB');
        }

        // Upload foto
        $foto = $this->request->getFile('foto');
        
        if ($foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama jika ada
            $peserta = $this->pesertaModel->find($pesertaId);
            if (!empty($peserta['foto']) && file_exists('uploads/peserta/' . $peserta['foto'])) {
                @unlink('uploads/peserta/' . $peserta['foto']);
            }

            // Upload foto baru
            $fotoName = $foto->getRandomName();
            $foto->move('uploads/peserta', $fotoName);

            // Update database
            $dataUpdate = ['foto' => $fotoName];
            
            if ($this->pesertaModel->update($pesertaId, $dataUpdate)) {
                return redirect()->to('/peserta/profil')->with('success', 'Foto profil berhasil diperbarui');
            }
        }

        return redirect()->back()->with('error', 'Gagal mengupload foto');
    }
}
