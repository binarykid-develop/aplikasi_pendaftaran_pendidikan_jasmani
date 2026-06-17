<?php

namespace App\Controllers\Instruktur;

use App\Controllers\BaseController;
use App\Models\InstrukturModel;
use App\Models\TransaksiModel;
use App\Models\PesertaModel;
use App\Models\JadwalModel;
use App\Models\KelasPesertaModel;

class AdopsiPeserta extends BaseController
{
    protected $instrukturModel;
    protected $transaksiModel;
    protected $pesertaModel;
    protected $jadwalModel;
    protected $kelasPesertaModel;

    public function __construct()
    {
        $this->instrukturModel = new InstrukturModel();
        $this->transaksiModel = new TransaksiModel();
        $this->pesertaModel = new PesertaModel();
        $this->jadwalModel = new JadwalModel();
        $this->kelasPesertaModel = new KelasPesertaModel();
    }

    /**
     * Halaman daftar peserta aktif yang bisa di-adopsi
     */
    public function index()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil data instruktur untuk mendapatkan lokasi
        $instruktur = $this->instrukturModel->find($instrukturId);
        $lokasiInstruktur = $instruktur['lokasi_pelatihan'] ?? '';

        $data = [
            'title' => 'Adopsi Peserta Aktif',
            'breadcrumb' => ['Adopsi Peserta'],
            'active' => 'adopsi_peserta',
            'lokasi' => $lokasiInstruktur
        ];

        return view('instruktur/adopsi_peserta/index', $data);
    }

    /**
     * Get data peserta yang belum di-assign ke instruktur via AJAX
     */
    public function getData()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return $this->response->setJSON(['data' => []]);
        }

        // Ambil data instruktur untuk mendapatkan lokasi
        $instruktur = $this->instrukturModel->find($instrukturId);
        $lokasiInstruktur = $instruktur['lokasi_pelatihan'] ?? '';
        $normalizedLokasi = InstrukturModel::normalizeLokasi($lokasiInstruktur);

        $db = db_connect();

        // Query peserta yang sudah lunas tapi belum di-assign ke instruktur di lokasi yang sama
        $builder = $this->transaksiModel->builder();
        
        $pesertaList = $builder->select('
                transaksi.id as transaksi_id,
                transaksi.kode_transaksi,
                transaksi.lokasi_pelatihan,
                transaksi.tanggal_mulai,
                transaksi.tanggal_selesai,
                transaksi.status_pembayaran,
                peserta.id as peserta_id,
                peserta.nama_lengkap,
                peserta.email,
                peserta.no_telepon,
                peserta.foto,
                paket.nama_paket,
                paket.durasi_bulan
            ')
            ->join('peserta', 'peserta.id = transaksi.peserta_id')
            ->join('paket', 'paket.id = transaksi.paket_id')
            ->where('transaksi.status_pembayaran', 'lunas')
            ->where('peserta.status', 'aktif')
            ->where(InstrukturModel::lokasiSql('transaksi.lokasi_pelatihan') . ' = ' . $db->escape($normalizedLokasi), null, false)
            ->where('transaksi.id NOT IN (SELECT transaksi_id FROM kelas_peserta WHERE instruktur_id = ' . (int) $instrukturId . ')', null, false)
            ->orderBy('transaksi.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $nomor = 1;
        $output = [];

        if (count($pesertaList) > 0) {
            foreach ($pesertaList as $key) {
                // Foto
                if (!empty($key['foto'])) {
                    $foto = "<img src='" . base_url('uploads/pendaftaran/' . $key['foto']) . "' alt='foto' class='rounded-circle' style='width:40px; height:40px; object-fit:cover;'>";
                } else {
                    $foto = "<img src='" . base_url('assets-admin/images/author/avatar.png') . "' alt='foto' class='rounded-circle' style='width:40px; height:40px; object-fit:cover;'>";
                }

                $output[] = [
                    'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                    'col2' => "<div>
                                <div class='d-flex align-items-center'>
                                    {$foto}
                                    <div class='ml-3'>
                                        <h6 class='mb-0'>{$key['nama_lengkap']}</h6>
                                        <small class='text-muted'><i class='fa fa-envelope'></i> {$key['email']}</small>
                                    </div>
                                </div>
                              </div>",
                    'col3' => "<div>
                                <div><strong>{$key['nama_paket']}</strong></div>
                                <small class='text-muted'>{$key['kode_transaksi']}</small>
                              </div>",
                    'col4' => "<div class='text-center'>
                                <span class='badge badge-info'>" . strtoupper($key['lokasi_pelatihan']) . "</span>
                              </div>",
                    'col5' => "<div class='text-center'>
                                <small>" . date('d/m/Y', strtotime($key['tanggal_mulai'])) . " s/d<br>" . date('d/m/Y', strtotime($key['tanggal_selesai'])) . "</small>
                              </div>",
                    'col6' => "<div class='text-center'>
                                <button type='button' class='btn btn-rounded btn-sm btn-success' onclick='_btnAdopsi(\"{$key['transaksi_id']}\",\"{$key['peserta_id']}\",\"{$key['nama_lengkap']}\")' title='Adopsi Peserta'><i class='fa fa-plus'></i> Adopsi</button>
                              </div>"
                ];
            }
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }

    /**
     * Form pilih jadwal untuk adopsi peserta
     */
    public function formAdopsi()
    {
        $transaksiId = $this->request->getPost('transaksi_id');
        $pesertaId = $this->request->getPost('peserta_id');
        $instrukturId = session()->get('instruktur_id');

        // Ambil data transaksi
        $transaksi = $this->transaksiModel->find($transaksiId);
        $peserta = $this->pesertaModel->find($pesertaId);

        // Ambil jadwal instruktur ini
        $jadwalList = $this->jadwalModel->where('instruktur_id', $instrukturId)
                                       ->where('status', 'aktif')
                                       ->findAll();

        $data = [
            'transaksi' => $transaksi,
            'peserta' => $peserta,
            'jadwal_list' => $jadwalList
        ];

        return view('instruktur/adopsi_peserta/form_adopsi', $data);
    }

    /**
     * Proses adopsi peserta ke jadwal/kelas (bisa multiple)
     */
    public function prosesAdopsi()
    {
        $transaksiId = $this->request->getPost('transaksi_id');
        $pesertaId = $this->request->getPost('peserta_id');
        $jadwalIds = $this->request->getPost('jadwal_id'); // Array of jadwal IDs
        $instrukturId = session()->get('instruktur_id');

        // Validasi
        if (empty($jadwalIds) || !is_array($jadwalIds)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pilih minimal satu jadwal!'
            ]);
        }

        // Ambil data transaksi untuk tanggal
        $transaksi = $this->transaksiModel->find($transaksiId);

        if (!$transaksi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data transaksi tidak ditemukan!'
            ]);
        }

        $insertedCount = 0;
        $skippedCount = 0;
        $failedCount = 0;

        // Loop untuk setiap jadwal yang dipilih
        foreach ($jadwalIds as $jadwalId) {
            // Cek apakah sudah di-adopsi di jadwal ini sebelumnya
            $existing = $this->kelasPesertaModel
                ->where('transaksi_id', $transaksiId)
                ->where('jadwal_id', $jadwalId)
                ->where('instruktur_id', $instrukturId)
                ->first();

            if ($existing) {
                $skippedCount++;
                continue;
            }

            // Insert ke kelas_peserta
            $dataKelas = [
                'transaksi_id' => $transaksiId,
                'peserta_id' => $pesertaId,
                'jadwal_id' => $jadwalId,
                'instruktur_id' => $instrukturId,
                'tanggal_bergabung' => $transaksi['tanggal_mulai'],
                'tanggal_selesai' => $transaksi['tanggal_selesai'],
                'status' => 'aktif'
            ];

            if ($this->kelasPesertaModel->insert($dataKelas)) {
                $insertedCount++;
            } else {
                $failedCount++;
            }
        }

        // Generate message berdasarkan hasil
        if ($insertedCount > 0) {
            $message = "Peserta berhasil di-adopsi ke {$insertedCount} kelas!";
            if ($skippedCount > 0) {
                $message .= " ({$skippedCount} kelas dilewati karena sudah terdaftar)";
            }
            return $this->response->setJSON([
                'success' => true,
                'message' => $message
            ]);
        } elseif ($skippedCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Peserta sudah terdaftar di semua jadwal yang dipilih!'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengadopsi peserta. Silakan coba lagi.'
            ]);
        }
    }

    /**
     * Daftar peserta yang sudah di-adopsi
     */
    public function pesertaSaya()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $data = [
            'title' => 'Peserta Saya',
            'breadcrumb' => ['Adopsi Peserta', 'Peserta Saya'],
            'active' => 'peserta_saya'
        ];

        return view('instruktur/adopsi_peserta/peserta_saya', $data);
    }

    /**
     * Get data peserta yang sudah di-adopsi
     */
    public function getDataPesertaSaya()
    {
        $instrukturId = session()->get('instruktur_id');
        
        if (!$instrukturId) {
            return $this->response->setJSON(['data' => []]);
        }

        $pesertaList = $this->kelasPesertaModel
            ->select('kelas_peserta.*, peserta.nama_lengkap, peserta.email, peserta.no_telepon, peserta.foto, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, paket.nama_paket')
            ->join('peserta', 'peserta.id = kelas_peserta.peserta_id')
            ->join('jadwal', 'jadwal.id = kelas_peserta.jadwal_id')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id')
            ->join('paket', 'paket.id = transaksi.paket_id')
            ->where('kelas_peserta.instruktur_id', $instrukturId)
            ->where('kelas_peserta.status', 'aktif')
            ->orderBy('kelas_peserta.created_at', 'DESC')
            ->findAll();

        $nomor = 1;
        $output = [];

        foreach ($pesertaList as $key) {
            // Foto
            if (!empty($key['foto'])) {
                $foto = "<img src='" . base_url('uploads/pendaftaran/' . $key['foto']) . "' alt='foto' class='rounded-circle' style='width:40px; height:40px; object-fit:cover;'>";
            } else {
                $foto = "<img src='" . base_url('assets-admin/images/author/avatar.png') . "' alt='foto' class='rounded-circle' style='width:40px; height:40px; object-fit:cover;'>";
            }

            $output[] = [
                'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                'col2' => "<div>
                            <div class='d-flex align-items-center'>
                                {$foto}
                                <div class='ml-3'>
                                    <h6 class='mb-0'>{$key['nama_lengkap']}</h6>
                                    <small class='text-muted'><i class='fa fa-envelope'></i> {$key['email']}</small>
                                </div>
                            </div>
                          </div>",
                'col3' => "<div>{$key['nama_paket']}</div>",
                'col4' => "<div>
                            <div><strong>{$key['hari']}</strong></div>
                            <small>{$key['jam_mulai']} - {$key['jam_selesai']}</small>
                          </div>",
                'col5' => "<div class='text-center'>
                            <small>" . date('d/m/Y', strtotime($key['tanggal_bergabung'])) . " s/d<br>" . date('d/m/Y', strtotime($key['tanggal_selesai'])) . "</small>
                          </div>",
                'col6' => "<div class='text-center'>
                            <span class='badge badge-success'>Aktif</span>
                          </div>"
            ];
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }
}
