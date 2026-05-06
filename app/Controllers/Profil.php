<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenggunaModel;

class Profil extends BaseController
{
    protected $m_pengguna;

    public function __construct()
    {
        $this->m_pengguna = new PenggunaModel();
    }

    public function index()
    {
        // Ambil data user yang sedang login
        $userId = session()->get('user_id');
        $user = $this->m_pengguna->find($userId);

        $data = [
            'title' => 'profil',
            'active' => 'profil',
            'user' => $user
        ];
        
        return view('admin/profil/index', $data);
    }

    public function update()
    {
        if ($this->request->isAJAX()) {
            $userId = session()->get('user_id');
            $nama = $this->request->getPost('nama');
            $email = $this->request->getPost('email');
            $telepon = $this->request->getPost('telepon');
            $jenis_kelamin = $this->request->getPost('jenis_kelamin');
            $alamat = $this->request->getPost('alamat');
            $old_foto = $this->request->getPost('old_foto');

            // Ambil data user lama
            $userLama = $this->m_pengguna->find($userId);
            
            if (!$userLama) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Data user tidak ditemukan']);
            }

            // Cek apakah email sudah digunakan oleh user lain (hanya jika email diubah)
            if (strtolower(trim($email)) != strtolower(trim($userLama['email']))) {
                $cekEmail = $this->m_pengguna->where('email', $email)
                                             ->where('status_cd', 'normal')
                                             ->first();

                if ($cekEmail) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Email sudah digunakan oleh user lain']);
                }
            }

            // Handle upload foto baru
            $fotoName = $old_foto;
            $foto = $this->request->getFile('foto_profil');
            
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                // Validasi file
                $validationRule = [
                    'foto_profil' => [
                        'rules' => 'uploaded[foto_profil]|max_size[foto_profil,2048]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png]',
                    ],
                ];
                
                if (!$this->validate($validationRule)) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'File foto tidak valid. Maksimal 2MB (JPG, PNG, JPEG)']);
                }
                
                // Hapus foto lama jika ada
                if ($old_foto && file_exists(FCPATH . 'assets-admin/foto-profil/' . $old_foto)) {
                    unlink(FCPATH . 'assets-admin/foto-profil/' . $old_foto);
                }
                
                // Generate nama file unik
                $fotoName = 'profile_' . time() . '_' . $foto->getRandomName();
                // Pindahkan file ke folder
                $foto->move(FCPATH . 'assets-admin/foto-profil', $fotoName);
            }

            $data = [
                'nama' => strtoupper($nama),
                'email' => $email,
                'telepon' => $telepon,
                'jenis_kelamin' => $jenis_kelamin,
                'alamat' => strtoupper($alamat),
                'foto_profil' => $fotoName,
                'updated_user' => $userId,
                'updated_dttm' => date('Y-m-d H:i:s')
            ];

            try {
                $res = $this->m_pengguna->update($userId, $data);
                
                if ($res !== false) {
                    // Update session
                    session()->set('nama', $data['nama']);
                    return $this->response->setJSON(['sukses' => true, 'message' => 'Profil berhasil diupdate']);
                } else {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Gagal mengupdate profil']);
                }
            } catch (\Exception $e) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Error: ' . $e->getMessage()]);
            }
        }
    }

    public function updatePassword()
    {
        if ($this->request->isAJAX()) {
            $userId = session()->get('user_id');
            $passwordLama = $this->request->getPost('password_lama');
            $passwordBaru = $this->request->getPost('password_baru');
            $konfirmasiPassword = $this->request->getPost('konfirmasi_password');

            // Validasi
            if (empty($passwordLama) || empty($passwordBaru) || empty($konfirmasiPassword)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Semua field harus diisi']);
            }

            if ($passwordBaru !== $konfirmasiPassword) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Password baru dan konfirmasi password tidak sama']);
            }

            if (strlen($passwordBaru) < 6) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Password minimal 6 karakter']);
            }

            // Ambil data user
            $user = $this->m_pengguna->find($userId);
            
            // Cek password lama (sesuai dengan format di seeder: sha1(md5()))
            $passwordLamaHash = sha1(md5($passwordLama));
            
            if ($user['password'] !== $passwordLamaHash) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Password lama tidak sesuai']);
            }

            // Update password baru
            $data = [
                'password' => sha1(md5($passwordBaru)),
                'updated_user' => $userId,
                'updated_dttm' => date('Y-m-d H:i:s')
            ];

            try {
                $res = $this->m_pengguna->update($userId, $data);
                
                if ($res !== false) {
                    return $this->response->setJSON(['sukses' => true, 'message' => 'Password berhasil diupdate']);
                } else {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Gagal mengupdate password']);
                }
            } catch (\Exception $e) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Error: ' . $e->getMessage()]);
            }
        }
    }
}
