<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PesertaFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Cek apakah peserta sudah login
        if (!$session->get('peserta_logged_in')) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'success'  => false,
                    'message'  => 'Session expired. Silakan login kembali.',
                    'redirect' => base_url('peserta/login'),
                ]);
            }

            return redirect()->to('/peserta/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek masa aktif paket peserta
        $pesertaId = $session->get('peserta_id');
        
        // Ambil transaksi terakhir peserta yang lunas
        $transaksiModel = new \App\Models\TransaksiModel();
        $transaksi = $transaksiModel->where('peserta_id', $pesertaId)
                                    ->where('status_pembayaran', 'lunas')
                                    ->orderBy('created_at', 'DESC')
                                    ->first();

        if (!$transaksi) {
            // Tidak punya paket aktif sama sekali
            $session->set('paket_status', 'tidak_ada');
            $session->set('paket_expired', true);
            
            // Izinkan akses ke dashboard dan paket (untuk beli paket)
            $currentPath = $request->getUri()->getPath();
            $allowedPaths = [
                '/peserta',
                '/peserta/dashboard',
                '/peserta/paket',
                '/peserta/paket/',
                '/peserta/paket/getData',
                '/peserta/paket/getFormPilih',
                '/peserta/paket/prosesPilih',
                '/peserta/absensi',
                '/peserta/absensi/',
                '/peserta/penilaian',
                '/peserta/penilaian/',
            ];
            
            // Cek apakah path dimulai dengan allowed path
            $isAllowed = false;
            foreach ($allowedPaths as $allowed) {
                if ($currentPath === $allowed || strpos($currentPath, $allowed) === 0) {
                    $isAllowed = true;
                    break;
                }
            }
            
            if (!$isAllowed) {
                return redirect()->to('/peserta/dashboard')->with('warning', 'Anda belum memiliki paket aktif. Silakan beli paket terlebih dahulu.');
            }
            return null;
        }

        // Cek apakah paket masih aktif
        $today = date('Y-m-d');
        $tanggalSelesai = $transaksi['tanggal_selesai'];

        if ($today > $tanggalSelesai) {
            // Paket sudah expired
            $session->set('paket_status', 'expired');
            $session->set('paket_expired', true);
            $session->set('tanggal_expired', $tanggalSelesai);
            
            // Izinkan akses ke dashboard, paket (untuk perpanjang), dan transaksi (untuk upload bukti)
            $currentPath = $request->getUri()->getPath();
            $allowedPaths = [
                '/peserta', 
                '/peserta/dashboard', 
                '/peserta/paket', 
                '/peserta/paket/', 
                '/peserta/paket/getData', 
                '/peserta/paket/getFormPilih', 
                '/peserta/paket/prosesPilih',
                '/peserta/transaksi',
                '/peserta/transaksi/',
                '/peserta/transaksi/bayar',
                '/peserta/transaksi/upload',
                '/peserta/transaksi/detail',
                '/peserta/absensi',
                '/peserta/absensi/',
                '/peserta/penilaian',
                '/peserta/penilaian/',
            ];
            
            // Cek apakah path dimulai dengan allowed path
            $isAllowed = false;
            foreach ($allowedPaths as $allowed) {
                if ($currentPath === $allowed || strpos($currentPath, $allowed) === 0) {
                    $isAllowed = true;
                    break;
                }
            }
            
            if (!$isAllowed) {
                return redirect()->to('/peserta/dashboard')->with('warning', 'Paket Anda sudah habis masa berlakunya. Silakan perpanjang paket untuk melanjutkan.');
            }
        } else {
            // Paket masih aktif
            $sisaHari = (strtotime($tanggalSelesai) - strtotime($today)) / (60 * 60 * 24);
            $session->set('paket_status', 'aktif');
            $session->set('paket_expired', false);
            $session->set('tanggal_selesai', $tanggalSelesai);
            $session->set('sisa_hari', ceil($sisaHari));
            
            // Warning jika paket akan habis dalam 7 hari
            if ($sisaHari <= 7 && $sisaHari > 0) {
                $session->setFlashdata('warning', 'Paket Anda akan habis dalam ' . ceil($sisaHari) . ' hari. Segera perpanjang!');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
