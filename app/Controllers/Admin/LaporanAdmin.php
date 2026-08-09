<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PendaftaranModel;
use App\Models\PesertaModel;
use App\Models\TransaksiModel;

class LaporanAdmin extends BaseController
{
    protected $pendaftaranModel;
    protected $pesertaModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->pesertaModel = new PesertaModel();
        $this->transaksiModel = new TransaksiModel();
    }

    public function pendaftaran()
    {
        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');

        $data = [
            'title' => 'Laporan Pendaftaran',
            'active' => 'laporan',
            'pendaftaran' => $this->pendaftaranModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/laporan/pendaftaran', $data);
    }

    public function peserta()
    {
        apply_lokasi_scope($this->pesertaModel, 'lokasi');

        $data = [
            'title' => 'Laporan Peserta',
            'active' => 'laporan',
            'peserta' => $this->pesertaModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/laporan/peserta', $data);
    }

    public function pembayaran()
    {
        $data = [
            'title' => 'Laporan Pembayaran',
            'active' => 'laporan',
            'transaksi' => $this->transaksiModel->getTransaksiWithDetails(null, scope_lokasi()),
        ];

        return view('admin/laporan/pembayaran', $data);
    }

    public function exportPembayaran()
    {
        $transaksi = $this->transaksiModel->getTransaksiWithDetails(null, scope_lokasi());

        $filename = 'laporan_pembayaran_' . date('Ymd_His') . '.xls';

        $statusLabel = static function ($status) {
            return match ($status) {
                'lunas'   => 'Lunas',
                'ditolak' => 'Ditolak',
                default   => 'Pending',
            };
        };

        $html  = '<table border="1">';
        $html .= '<thead><tr>'
            . '<th>No</th>'
            . '<th>Kode Transaksi</th>'
            . '<th>Nama Peserta</th>'
            . '<th>Email</th>'
            . '<th>Paket</th>'
            . '<th>Durasi</th>'
            . '<th>Lokasi Dipilih</th>'
            . '<th>Total Bayar</th>'
            . '<th>Tanggal Transaksi</th>'
            . '<th>Status</th>'
            . '</tr></thead><tbody>';

        if (!empty($transaksi)) {
            foreach ($transaksi as $index => $item) {
                $durasiLabel = ((int) ($item['durasi_bulan'] ?? 0) > 0) ? $item['durasi_bulan'] . ' bulan' : 'Sampai Tes';
                $lokasi      = !empty($item['lokasi_pelatihan']) ? $item['lokasi_pelatihan'] : 'Tidak dipilih';
                $tanggal     = !empty($item['tanggal_transaksi']) ? date('d M Y H:i', strtotime($item['tanggal_transaksi'])) : '-';

                $html .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td>' . esc($item['kode_transaksi']) . '</td>'
                    . '<td>' . esc($item['nama_peserta']) . '</td>'
                    . '<td>' . esc($item['email']) . '</td>'
                    . '<td>' . esc($item['nama_paket']) . '</td>'
                    . '<td>' . esc($durasiLabel) . '</td>'
                    . '<td>' . esc($lokasi) . '</td>'
                    . '<td>Rp ' . number_format($item['total_bayar'], 0, ',', '.') . '</td>'
                    . '<td>' . esc($tanggal) . '</td>'
                    . '<td>' . esc($statusLabel($item['status_pembayaran'] ?? '')) . '</td>'
                    . '</tr>';
            }
        } else {
            $html .= '<tr><td colspan="10">Tidak ada data pembayaran</td></tr>';
        }

        $html .= '</tbody></table>';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->setBody("\xEF\xBB\xBF" . $html);
    }
}
