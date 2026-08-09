<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\PaketModel;
use App\Models\TransaksiModel;

class PaketPeserta extends BaseController
{
    protected $paketModel;
    protected $transaksiModel;
    
    public function __construct()
    {
        $this->paketModel = new PaketModel();
        $this->transaksiModel = new TransaksiModel();
    }

    // Halaman pilih paket dengan DataTables
    public function index()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return redirect()->to('/peserta/login');
        }

        // Get peserta data untuk lokasi default
        $pesertaModel = new \App\Models\PesertaModel();
        $peserta = $pesertaModel->find(session()->get('peserta_id'));

        // Get daftar lokasi dari paket yang aktif (hanya paket dalam rentang tanggal)
        $today = date('Y-m-d');
        $lokasiList = $this->paketModel->select('lokasi')
                                       ->distinct()
                                       ->where('status', 'aktif')
                                       ->where('lokasi IS NOT NULL')
                                       ->where('lokasi !=', '')
                                       ->where('tanggal_mulai IS NOT NULL', null, false)
                                       ->where('tanggal_mulai <=', $today)
                                       ->where('tanggal_selesai IS NOT NULL', null, false)
                                       ->where('tanggal_selesai >=', $today)
                                       ->orderBy('lokasi', 'ASC')
                                       ->findAll();

        $data = [
            'title'       => 'Pilih Paket Pelatihan',
            'active'      => 'paket',
            'peserta'     => $peserta,
            'lokasi_list' => $lokasiList
        ];
        
        return view('peserta/paket/index', $data);
    }

    // Get data paket via AJAX
    public function getData()
    {
        // Get filter lokasi dari request
        $filterLokasi = $this->request->getGet('lokasi');

        // Query paket aktif dengan filter
        $builder = $this->paketModel->builder();
        $builder->where('status', 'aktif');
        
        $today = date('Y-m-d');
        $builder->where('tanggal_mulai IS NOT NULL', null, false)
                ->where('tanggal_mulai <=', $today)
                ->where('tanggal_selesai IS NOT NULL', null, false)
                ->where('tanggal_selesai >=', $today);
        
        // Filter by lokasi jika dipilih
        if (!empty($filterLokasi)) {
            $builder->where('lokasi', $filterLokasi);
        }
        
        $builder->orderBy('durasi_bulan', 'ASC');
        $res = $builder->get()->getResultArray();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Hitung harga setelah diskon
                $hargaAsli = $key['harga'];
                $diskon = $key['diskon'] ?? 0;
                $hargaSetelahDiskon = $hargaAsli - ($hargaAsli * $diskon / 100);

                // Format harga
                $hargaDisplay = $diskon > 0 
                    ? "<div><s class='text-muted'>Rp " . number_format($hargaAsli, 0, ',', '.') . "</s></div>
                       <div class='text-success font-weight-bold'>Rp " . number_format($hargaSetelahDiskon, 0, ',', '.') . "</div>
                       <span class='badge badge-danger'>{$diskon}% OFF</span>"
                    : "<div class='font-weight-bold'>Rp " . number_format($hargaAsli, 0, ',', '.') . "</div>";

                // Fasilitas (max 3 items untuk display)
                $fasilitasArray = !empty($key['fasilitas']) ? explode(',', $key['fasilitas']) : [];
                $fasilitasDisplay = '';
                if (count($fasilitasArray) > 0) {
                    $fasilitasLimit = array_slice($fasilitasArray, 0, 3);
                    foreach ($fasilitasLimit as $fas) {
                        $fasilitasDisplay .= "<li class='text-sm'>" . trim($fas) . "</li>";
                    }
                    if (count($fasilitasArray) > 3) {
                        $fasilitasDisplay .= "<li class='text-sm text-muted'>+" . (count($fasilitasArray) - 3) . " lainnya</li>";
                    }
                }

                $durasiLabel = ((int) ($key['durasi_bulan'] ?? 0) > 0)
                        ? $key['durasi_bulan'] . " Bulan"
                        : "Sampai Tes";

                // Lokasi badge
                $lokasiBadge = !empty($key['lokasi']) 
                    ? "<span class='badge badge-info'><i class='fa fa-map-marker'></i> " . strtoupper($key['lokasi']) . "</span>"
                    : "";

                // Periode paket (tanggal awal dan akhir)
                $periodeDisplay = "";
                $tanggalMulai = $key['tanggal_mulai'] ?? null;
                $tanggalSelesai = $key['tanggal_selesai'] ?? null;
                
                if (!empty($tanggalMulai) && !empty($tanggalSelesai)) {
                    $mulaiFormatted = date('d M Y', strtotime($tanggalMulai));
                    $selesaiFormatted = date('d M Y', strtotime($tanggalSelesai));
                    $periodeDisplay = "<small class='text-muted'><i class='fa fa-calendar'></i> {$mulaiFormatted} - {$selesaiFormatted}</small><br>";
                } elseif (!empty($tanggalMulai)) {
                    $mulaiFormatted = date('d M Y', strtotime($tanggalMulai));
                    $periodeDisplay = "<small class='text-muted'><i class='fa fa-calendar'></i> Mulai: {$mulaiFormatted}</small><br>";
                } elseif (!empty($tanggalSelesai)) {
                    $selesaiFormatted = date('d M Y', strtotime($tanggalSelesai));
                    $periodeDisplay = "<small class='text-muted'><i class='fa fa-calendar'></i> Sampai: {$selesaiFormatted}</small><br>";
                }

                $output[] = array(
                        'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                        'col2' => "<div>
                                        <h6 class='mb-1'>{$key['nama_paket']}</h6>
                                        <small class='text-muted'>Durasi: {$durasiLabel}</small><br>
                                        {$periodeDisplay}
                                        {$lokasiBadge}
                                    </div>",
                    'col3' => $hargaDisplay,
                    'col4' => "<ul class='mb-0 pl-3'>" . $fasilitasDisplay . "</ul>",
                    'col5' => "<div class='text-center'>
                                <button type='button' class='btn btn-rounded btn-sm btn-primary' onclick='_btnPilih(\"{$key['id']}\",\"{$key['nama_paket']}\")' title='Pilih Paket'><i class='fa fa-shopping-cart'></i> Pilih</button>
                              </div>"
                );
            }
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }

    // Get form pilih paket via AJAX
    public function getFormPilih()
    {
        $paketId = $this->request->getPost('paket_id');
        $paket = $this->paketModel->find($paketId);
        
        if (!$paket) {
            return $this->response->setJSON(['error' => 'Paket tidak ditemukan']);
        }

        if (!$this->paketModel->isPaketAktifSekarang($paket)) {
            return $this->response->setJSON(['error' => 'Paket tidak aktif atau sudah melewati masa berlaku']);
        }

        // Ambil daftar lokasi dari instruktur yang aktif
        $instrukturModel = new \App\Models\InstrukturModel();
        $lokasiList = $instrukturModel->select('lokasi_pelatihan')
                                      ->distinct()
                                      ->where('status', 'aktif')
                                      ->where('lokasi_pelatihan IS NOT NULL')
                                      ->where('lokasi_pelatihan !=', '')
                                      ->orderBy('lokasi_pelatihan', 'ASC')
                                      ->findAll();

        $data = [
            'paket' => $paket,
            'lokasi_list' => $lokasiList
        ];
        
        return view('peserta/paket/form_pilih', $data);
    }

    // Proses pilih paket dengan upload bukti
    public function prosesPilih()
    {
        // Cek login
        if (!session()->get('peserta_logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Session expired. Silakan login kembali.'
            ]);
        }

        $paketId = $this->request->getPost('paket_id');
        $lokasi = $this->request->getPost('lokasi');
        $buktiFile = $this->request->getFile('bukti_pembayaran');

        $paket = $this->paketModel->find($paketId);

        if (!$paket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Paket tidak ditemukan'
            ]);
        }

        if (!$this->paketModel->isPaketAktifSekarang($paket)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Paket tidak aktif atau sudah melewati masa berlaku'
            ]);
        }

        $paketLokasi = $paket['lokasi'] ?? '';

        // Validasi
        if (empty($lokasi) && empty($paketLokasi)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Lokasi latihan harus dipilih!'
            ]);
        }

        $lokasi = !empty($paketLokasi) ? $paketLokasi : $lokasi;

        if (!$buktiFile || !$buktiFile->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $buktiFile ? $buktiFile->getErrorString() : 'Bukti pembayaran harus diupload!'
            ]);
        }

        // Validasi file
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/pjpeg', 'image/png', 'image/x-png', 'image/webp'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $mimeType = strtolower($buktiFile->getMimeType() ?? '');
        $clientMimeType = strtolower($buktiFile->getClientMimeType() ?? '');
        $extension = strtolower($buktiFile->getClientExtension() ?: $buktiFile->getExtension());
        $imageInfo = @getimagesize($buktiFile->getTempName());

        if (
            $imageInfo === false ||
            (
                !in_array($mimeType, $allowedMimes, true) &&
                !in_array($clientMimeType, $allowedMimes, true)
            ) ||
            !in_array($extension, $allowedExtensions, true)
        ) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format file harus JPG, JPEG, PNG, atau WEBP!'
            ]);
        }

        if ($buktiFile->getSizeByUnit('mb') > 2) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ukuran file maksimal 2MB!'
            ]);
        }

        $uploadPath = FCPATH . 'uploads/bukti_pembayaran';
        if (!is_dir($uploadPath) && !mkdir($uploadPath, 0775, true)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Folder upload bukti pembayaran tidak bisa dibuat.'
            ]);
        }

        // Hitung harga setelah diskon
        $hargaAsli = $paket['harga'];
        $diskon = $paket['diskon'] ?? 0;
        $totalBayar = $hargaAsli - ($hargaAsli * $diskon / 100);

        // Buat transaksi baru
        $kodeTransaksi = $this->transaksiModel->generateKodeTransaksi();
        $buktiName = $buktiFile->getRandomName();
        
        $dataTransaksi = [
            'peserta_id'           => session()->get('peserta_id'),
            'paket_id'             => $paketId,
            'lokasi_pelatihan'     => strtoupper($lokasi),
            'kode_transaksi'       => $kodeTransaksi,
            'tanggal_transaksi'    => date('Y-m-d H:i:s'),
            'total_bayar'          => $totalBayar,
            'metode_pembayaran'    => 'transfer',
            'bukti_pembayaran'     => $buktiName,
            'tanggal_upload_bukti' => date('Y-m-d H:i:s'),
            'status_pembayaran'    => 'pending'
        ];

        try {
            $buktiFile->move($uploadPath, $buktiName);
            $inserted = $this->transaksiModel->insert($dataTransaksi);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal submit paket peserta: {message}', ['message' => $e->getMessage()]);

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ]);
        }

        if ($inserted) {
            // Format pesan WhatsApp untuk admin
            $pesertaNama = session()->get('peserta_nama');
            $pesertaEmail = session()->get('peserta_email');
            
            $pesan = "🔔 NOTIFIKASI TRANSAKSI BARU\n\n";
            $pesan .= "Kode Transaksi: {$kodeTransaksi}\n";
            $pesan .= "Peserta: {$pesertaNama}\n";
            $pesan .= "Email: {$pesertaEmail}\n";
            $pesan .= "Paket: {$paket['nama_paket']}\n";
            $pesan .= "Lokasi: {$lokasi}\n";
            $pesan .= "Total: Rp " . number_format($totalBayar, 0, ',', '.') . "\n";
            $pesan .= "Status: Menunggu Verifikasi\n\n";
            $pesan .= "Silakan cek bukti pembayaran di sistem admin untuk verifikasi.";

            // Mapping nomor WhatsApp admin per lokasi
            $waMap = [
                'palembang' => '6288286582842',
                'jambi' => '6289657335371',
                'bengkulu' => '6282179793758',
                'bangka_belitung' => '6287788065618'
            ];

            $lokasiKey = strtolower(trim($lokasi));
            $lokasiKey = preg_replace('/\s+/', '_', $lokasiKey);
            $waAdmin = $waMap[$lokasiKey] ?? '6285273083460';

            // Return JSON dengan URL WhatsApp admin
            $waUrl = 'https://wa.me/' . $waAdmin . '?text=' . urlencode($pesan);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat!',
                'wa_url'  => $waUrl,
                'kode_transaksi' => $kodeTransaksi
            ]);
        } else {
            $errors = $this->transaksiModel->errors();

            return $this->response->setJSON([
                'success' => false,
                'message' => !empty($errors) ? implode(', ', $errors) : 'Gagal memproses transaksi'
            ]);
        }
    }
}
