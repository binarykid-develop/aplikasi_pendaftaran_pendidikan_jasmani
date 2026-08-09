<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PenggunaModel;
use App\Models\PesertaModel;
use App\Models\InstrukturModel;

class Login extends BaseController
{
    protected $penggunaModel;
    protected $pesertaModel;
    protected $instrukturModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
        $this->pesertaModel = new PesertaModel();
        $this->instrukturModel = new InstrukturModel();
    }

    public function index()
    {
        // Jika sudah login sebagai admin, redirect ke dashboard admin
        if (session()->get('logged_in')) {
            return redirect()->to('/admin/dashboard');
        }
        
        // Jika sudah login sebagai peserta, redirect ke dashboard peserta
        if (session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/dashboard');
        }
        
        // Jika sudah login sebagai instruktur, redirect ke dashboard instruktur
        if (session()->get('instruktur_logged_in')) {
            return redirect()->to('/instruktur/dashboard');
        }
        
        return view('admin/login');
    }

    public function prosesLogin()
    {
        // Validasi input
        $validation = \Config\Services::validation();
        
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi'
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} harus diisi'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validation->getErrors()
            ]);
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // STEP 1: Coba login sebagai ADMIN (dari tabel pengguna)
        $user = $this->penggunaModel
            ->where('username', $username)
            ->where('status_cd', 'normal')
            ->first();

        if ($user) {
            // Validasi: Akun admin tidak aktif
            if ($user['status_user'] != 'active') {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Akun Anda tidak aktif. Silakan hubungi administrator!'
                ]);
            }

            // Validasi password admin
            $passwordValid = false;
            
            // Cek jika password sudah di-hash (bcrypt dimulai dengan $2y$)
            if (isset($user['password']) && strpos($user['password'], '$2y$') === 0) {
                $passwordValid = password_verify($password, $user['password']);
            } 
            // Cek jika password menggunakan sha1(md5()) - sesuai dengan seeder
            else if (isset($user['password']) && $user['password'] === sha1(md5($password))) {
                $passwordValid = true;
            }
            // Jika plain text, bandingkan langsung
            else if (isset($user['password']) && $user['password'] === $password) {
                $passwordValid = true;
            }
            
            if ($passwordValid) {
                // Login berhasil sebagai ADMIN - Set session
                $sessionData = [
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'level' => $user['level'],
                    'lokasi' => $user['lokasi'] ?? null,
                    'logged_in' => true
                ];

                session()->set($sessionData);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Login berhasil! Mengalihkan ke dashboard...',
                    'redirect' => base_url('/admin/dashboard')
                ]);
            }
        }

        // STEP 2: Coba login sebagai PESERTA (dari tabel peserta)
        $peserta = $this->pesertaModel
            ->groupStart()
                ->where('username', $username)
                ->orWhere('email', $username)
            ->groupEnd()
            ->where('status', 'aktif')
            ->first();

        if ($peserta) {
            // Validasi password peserta
            $passwordValid = false;
            
            // Cek jika password sudah di-hash
            if (isset($peserta['password']) && strpos($peserta['password'], '$2y$') === 0) {
                $passwordValid = password_verify($password, $peserta['password']);
            }
            // Cek jika password masih plain text
            else if (isset($peserta['password']) && $peserta['password'] === $password) {
                $passwordValid = true;
            }
            
            if ($passwordValid) {
                // Login berhasil sebagai PESERTA - Set session
                $sessionData = [
                    'peserta_id' => $peserta['id'],
                    'peserta_username' => $peserta['username'],
                    'peserta_nama' => $peserta['nama_lengkap'],
                    'peserta_email' => $peserta['email'],
                    'peserta_logged_in' => true
                ];

                session()->set($sessionData);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Login berhasil! Mengalihkan ke dashboard...',
                    'redirect' => base_url('/peserta/dashboard')
                ]);
            }
        }

        // STEP 3: Coba login sebagai INSTRUKTUR (dari tabel instruktur)
        $instruktur = $this->instrukturModel
            ->groupStart()
                ->where('username', $username)
                ->orWhere('email', $username)
            ->groupEnd()
            ->where('status', 'aktif')
            ->first();

        if ($instruktur) {
            // Validasi password instruktur
            $passwordValid = false;
            
            // Cek jika password sudah di-hash
            if (isset($instruktur['password']) && strpos($instruktur['password'], '$2y$') === 0) {
                $passwordValid = password_verify($password, $instruktur['password']);
            }
            // Cek jika password masih plain text
            else if (isset($instruktur['password']) && $instruktur['password'] === $password) {
                $passwordValid = true;
            }
            
            if ($passwordValid) {
                // Login berhasil sebagai INSTRUKTUR - Set session
                $sessionData = [
                    'instruktur_id' => $instruktur['id'],
                    'instruktur_username' => $instruktur['username'],
                    'nama_instruktur' => $instruktur['nama_lengkap'],
                    'instruktur_email' => $instruktur['email'],
                    'foto_profil' => $instruktur['foto'] ?? 'default.png',
                    'instruktur_logged_in' => true
                ];

                session()->set($sessionData);

                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Login berhasil! Mengalihkan ke dashboard instruktur...',
                    'redirect' => base_url('/instruktur/dashboard')
                ]);
            }
        }

        // STEP 4: Jika tidak ketemu di admin, peserta, maupun instruktur, atau password salah
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Username/Email atau Password salah!'
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('message', 'Anda telah berhasil logout');
    }
}
