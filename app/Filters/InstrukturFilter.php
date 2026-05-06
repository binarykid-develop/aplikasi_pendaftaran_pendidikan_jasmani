<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class InstrukturFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah instruktur sudah login
        if (!session()->get('instruktur_logged_in')) {
            // Jika belum login, redirect ke halaman login
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu sebagai instruktur');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
