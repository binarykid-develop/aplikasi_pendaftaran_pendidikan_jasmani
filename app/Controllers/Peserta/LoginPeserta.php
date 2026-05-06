<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\PesertaModel;

class LoginPeserta extends BaseController
{
    protected $pesertaModel;
    
    public function __construct()
    {
        $this->pesertaModel = new PesertaModel();
    }

    // Halaman login peserta
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/dashboard');
        }

        $data = [
            'title' => 'Login Peserta'
        ];
        
        return view('peserta/login', $data);
    }

    // Proses login
    public function prosesLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $peserta = $this->pesertaModel->authenticate($username, $password);

        if ($peserta) {
            // Set session
            $sessionData = [
                'peserta_id'        => $peserta['id'],
                'peserta_username'  => $peserta['username'],
                'peserta_nama'      => $peserta['nama_lengkap'],
                'peserta_email'     => $peserta['email'],
                'peserta_logged_in' => true
            ];
            
            session()->set($sessionData);

            // Cek apakah request AJAX
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Login berhasil!',
                    'redirect' => base_url('/peserta/dashboard')
                ]);
            }

            return redirect()->to('/peserta/dashboard')->with('success', 'Login berhasil!');
        } else {
            // Cek apakah request AJAX
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Username atau password salah'
                ]);
            }

            return redirect()->back()->with('error', 'Username atau password salah');
        }
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/peserta/login')->with('success', 'Anda berhasil logout');
    }
}
