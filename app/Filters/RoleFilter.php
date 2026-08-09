<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi akses route berdasarkan level admin.
 * Daftar level yang diizinkan dikirim sebagai argument filter, mis:
 *   ['filter' => 'role:owner,admin_pusat']
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Harus sudah login sebagai admin
        if (!session()->get('logged_in')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu!');
            return redirect()->to('/login');
        }

        $allowed = $arguments ?? [];
        $level   = (string) (session()->get('level') ?? '');

        if (!empty($allowed) && !in_array($level, $allowed, true)) {
            session()->setFlashdata('error', 'Anda tidak memiliki hak akses untuk menu tersebut.');

            // Untuk request AJAX, balas dengan status 403 agar mudah ditangani client
            if ($request instanceof \CodeIgniter\HTTP\IncomingRequest && $request->isAJAX()) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON(['error' => 'Akses ditolak.']);
            }

            return redirect()->to('/admin/dashboard');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
