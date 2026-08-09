<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaketModel;

class PaketAdmin extends BaseController
{
    protected $m_paket;

    public function __construct()
    {
        $this->m_paket = new PaketModel();
    }

    public function index()
    {
        // Get daftar lokasi dari paket yang ada
        $lokasiList = $this->m_paket->select('lokasi')
                                    ->distinct()
                                    ->where('lokasi IS NOT NULL')
                                    ->where('lokasi !=', '')
                                    ->orderBy('lokasi', 'ASC')
                                    ->findAll();

        $data = [
            'title' => 'paket',
            'active' => 'paket',
            'lokasi_list' => $lokasiList
        ];
        return view('admin/paket/index', $data);
    }

    public function getData()
    {
        // Get filter lokasi dan status dari request
        $filterLokasi = $this->request->getPost('lokasi');
        $filterStatus = $this->request->getPost('status');

        // Query dengan filter
        $builder = $this->m_paket->builder();
        
        // Filter by lokasi jika dipilih
        if (!empty($filterLokasi)) {
            $builder->where('lokasi', $filterLokasi);
        }
        
        // Filter by status jika dipilih
        if (!empty($filterStatus)) {
            $builder->where('status', $filterStatus);
        }

        // Admin cabang hanya melihat paket di lokasinya
        apply_lokasi_scope($builder, 'lokasi');

        $builder->orderBy('id', 'DESC');
        $res = $builder->get()->getResultArray();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Coming soon: belum diisi tanggal atau tanggal mulai masih di masa depan
                $isComingSoon = empty($key['tanggal_mulai'])
                    || empty($key['tanggal_selesai'])
                    || strtotime($key['tanggal_mulai']) > strtotime(date('Y-m-d'));

                // Status badge
                if ($key['status'] == 'aktif') {
                    $status = "<span class='badge badge-success'><i class='fa fa-check-circle'></i> Aktif</span>";
                    $btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-danger' onclick='_nonaktifkan(\"{$key['id']}\",\"{$key['nama_paket']}\")'><i class='fa fa-times-circle'></i></button>";
                } else {
                    $status = "<span class='badge badge-danger'><i class='fa fa-ban'></i> Non-Aktif</span>";
                    $btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-success' onclick='_aktifkan(\"{$key['id']}\",\"{$key['nama_paket']}\")'><i class='fa fa-check'></i></button>";
                }

                if ($isComingSoon) {
                    $status .= "<br><span class='badge badge-warning mt-1'><i class='fa fa-hourglass-half'></i> Coming Soon</span>";
                }

                // Hitung harga setelah diskon
                $hargaAsli = number_format($key['harga'], 0, ',', '.');
                $diskon = $key['diskon'] ?? 0;
                $hargaSetelahDiskon = $key['harga'] - ($key['harga'] * $diskon / 100);
                
                $hargaDisplay = "<div>
                                    <h6 class='mb-0'>Rp {$hargaAsli}</h6>";
                if ($diskon > 0) {
                    $hargaDisplay .= "<small class='text-success'><i class='fa fa-tag'></i> Diskon {$diskon}%</small><br>";
                    $hargaDisplay .= "<small class='text-primary'><strong>Rp " . number_format($hargaSetelahDiskon, 0, ',', '.') . "</strong></small>";
                }
                $hargaDisplay .= "</div>";

                // Voucher badge
                $voucher = !empty($key['kode_voucher']) 
                    ? "<span class='badge badge-warning'><i class='fa fa-ticket-alt'></i> {$key['kode_voucher']}</span>" 
                    : "<span class='text-muted'>-</span>";

                $lokasiDisplay = !empty($key['lokasi'])
                    ? "<span class='badge badge-info'><i class='fa fa-map-marker'></i> " . strtoupper($key['lokasi']) . "</span>"
                    : '<span class="text-muted">-</span>';

                $durasiLabel = ((int) ($key['durasi_bulan'] ?? 0) > 0)
                        ? $key['durasi_bulan'] . " Bulan"
                        : "Sampai Tes";

                // Periode paket (tanggal awal dan akhir)
                $periodeDisplay = "";
                $tanggalMulai = $key['tanggal_mulai'] ?? null;
                $tanggalSelesai = $key['tanggal_selesai'] ?? null;
                
                if (!empty($tanggalMulai) && !empty($tanggalSelesai)) {
                    $mulaiFormatted = date('d M Y', strtotime($tanggalMulai));
                    $selesaiFormatted = date('d M Y', strtotime($tanggalSelesai));
                    $periodeDisplay = "<small class='text-info'><i class='fa fa-calendar'></i> {$mulaiFormatted} - {$selesaiFormatted}</small>";
                } elseif (!empty($tanggalMulai)) {
                    $mulaiFormatted = date('d M Y', strtotime($tanggalMulai));
                    $periodeDisplay = "<small class='text-info'><i class='fa fa-calendar'></i> Mulai: {$mulaiFormatted}</small>";
                } elseif (!empty($tanggalSelesai)) {
                    $selesaiFormatted = date('d M Y', strtotime($tanggalSelesai));
                    $periodeDisplay = "<small class='text-info'><i class='fa fa-calendar'></i> Sampai: {$selesaiFormatted}</small>";
                }

                $output[] = array(
                        'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                        'col2' => "<div>
                                        <h6 class='mb-1'>{$key['nama_paket']}</h6>
                                        <small class='text-muted'><i class='fa fa-clock'></i> {$durasiLabel}</small><br>
                                        {$periodeDisplay}
                                    </div>",
                    'col3' => "<div class='text-center'>{$lokasiDisplay}</div>",
                    'col4' => $hargaDisplay,
                    'col5' => "<div class='text-center'>{$voucher}</div>",
                    'col6' => "<div class='text-center'>{$status}</div>",
                    'col7' => "<div class='text-center'>
                                {$btnStatus}
                                <button type='button' class='btn btn-rounded btn-xs btn-warning' onclick='_btnDelete(\"{$key['id']}\",\"{$key['nama_paket']}\")'><i class='fa fa-trash'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnEdit(\"{$key['id']}\",\"{$key['nama_paket']}\")'><i class='fa fa-edit'></i></button>
                              </div>"
                );
            }
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }

    public function form()
    {
        if ($this->request->isAJAX()) {
            $csrfToken = csrf_token();
            $csrfHash = csrf_hash();

            $ret = "<div class='card-header'>
                        <h6 class='text-uppercase text-bold text-14 mg-b-0'>Form Data Paket</h6>
                        <small>Semua kolom yang bertanda (<b class='text-danger'>*</b>) harus diisi.</small>
                    </div>
                    <div class='card-body'>
                        <form id='formInput' method='post'>
                            <input type='hidden' name='$csrfToken' value='$csrfHash'>
                            <input type='hidden' name='id' id='id'>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='nama_paket'><b>Nama Paket:</b> <span class='text-danger'>*</span></label>
                                        <input type='text' class='form-control' id='nama_paket' name='nama_paket' placeholder='Contoh: Paket Silver, Gold, Platinum' required>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='durasi_bulan'><b>Durasi (Bulan):</b> <span class='text-danger'>*</span></label>
                                        <input type='number' class='form-control' id='durasi_bulan' name='durasi_bulan' placeholder='Contoh: 3' min='1' required>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='harga'><b>Harga:</b> <span class='text-danger'>*</span></label>
                                        <input type='number' class='form-control' id='harga' name='harga' placeholder='Contoh: 500000' min='0' required>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='diskon'><b>Diskon (%):</b></label>
                                        <input type='number' class='form-control' id='diskon' name='diskon' placeholder='Contoh: 10' min='0' max='100' value='0'>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='kode_voucher'><b>Kode Voucher:</b></label>
                                        <input type='text' class='form-control' id='kode_voucher' name='kode_voucher' placeholder='Contoh: PROMO2024'>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='lokasi'><b>Lokasi:</b> <span class='text-danger'>*</span></label>
                                        <select name='lokasi' id='lokasi' class='form-control' required>
                                            <option value='' disabled selected>-- Pilih Lokasi --</option>
                                            <option value='palembang'>Palembang</option>
                                            <option value='jambi'>Jambi</option>
                                            <option value='bengkulu'>Bengkulu</option>
                                            <option value='bangka_belitung'>Bangka Belitung</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='tanggal_mulai'><b>Tanggal Mulai:</b></label>
                                        <input type='date' class='form-control' id='tanggal_mulai' name='tanggal_mulai'>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='tanggal_selesai'><b>Tanggal Selesai:</b></label>
                                        <input type='date' class='form-control' id='tanggal_selesai' name='tanggal_selesai'>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='status'><b>Status:</b> <span class='text-danger'>*</span></label>
                                        <select name='status' id='status' class='form-control' required>
                                            <option value='' disabled selected>-- Pilih Status --</option>
                                            <option value='aktif'>Aktif</option>
                                            <option value='non-aktif'>Non-Aktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='deskripsi'><b>Deskripsi:</b></label>
                                        <textarea class='form-control' id='deskripsi' name='deskripsi' rows='3' placeholder='Deskripsi paket pelatihan'></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='fasilitas'><b>Fasilitas:</b></label>
                                        <textarea class='form-control' id='fasilitas' name='fasilitas' rows='3' placeholder='Contoh: Akses gym 24/7, Personal trainer, Konsultasi gizi'></textarea>
                                    </div>
                                </div>
                            </div>
                            <button type='button' class='btn btn-primary mt-4 pr-4 pl-4' onclick='_simpanData()'>Submit</button>
                            <button type='button' class='btn btn-secondary mt-4 ml-2' id='btnCancelForm'>Batal</button>
                        </form>
                    </div>";
            $ret .= "<script>
                        $('#btnCancelForm').click(function() {
                            $('#formData').addClass('d-none').html('');
                            $('#viewData').removeClass('d-none');
                        });
                    </script>";

            return $this->response->setBody($ret);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function insert_data()
    {
        if ($this->request->isAJAX()) {
            $nama_paket     = $this->request->getPost('nama_paket');
            $durasi_bulan   = $this->request->getPost('durasi_bulan');
            $harga          = $this->request->getPost('harga');
            $diskon         = $this->request->getPost('diskon') ?? 0;
            $kode_voucher   = $this->request->getPost('kode_voucher');
            $status         = $this->request->getPost('status');
            $lokasi         = $this->request->getPost('lokasi');
            $deskripsi      = $this->request->getPost('deskripsi');
            $fasilitas      = $this->request->getPost('fasilitas');
            $tanggal_mulai  = $this->request->getPost('tanggal_mulai');
            $tanggal_selesai = $this->request->getPost('tanggal_selesai');

            if (!empty($tanggal_mulai) && !empty($tanggal_selesai) && $tanggal_selesai < $tanggal_mulai) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai']);
            }

            $data = [
                'nama_paket'    => strtoupper($nama_paket),
                'durasi_bulan'  => $durasi_bulan,
                'harga'         => $harga,
                'diskon'        => $diskon,
                'kode_voucher'  => strtoupper($kode_voucher),
                'status'        => $status,
                'lokasi'        => !empty($lokasi) ? strtolower(trim($lokasi)) : null,
                'tanggal_mulai' => !empty($tanggal_mulai) ? $tanggal_mulai : null,
                'tanggal_selesai' => !empty($tanggal_selesai) ? $tanggal_selesai : null,
                'deskripsi'     => $deskripsi,
                'fasilitas'     => $fasilitas,
            ];

            try {
                $res = $this->m_paket->insert($data);
                if ($res) {
                    return $this->response->setJSON(['sukses' => true]);
                } else {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Gagal menyimpan data']);
                }
            } catch (\Exception $e) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Error: ' . $e->getMessage()]);
            }
        }
    }

    public function get_edit()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getVar('id');
            $data = $this->m_paket->find($id);
            echo json_encode($data);
        } else {
            exit('Request Error');
        }
    }

    public function update_data()
    {
        if ($this->request->isAJAX()) {
            $id             = $this->request->getPost('id');
            $nama_paket     = $this->request->getPost('nama_paket');
            $durasi_bulan   = $this->request->getPost('durasi_bulan');
            $harga          = $this->request->getPost('harga');
            $diskon         = $this->request->getPost('diskon') ?? 0;
            $kode_voucher   = $this->request->getPost('kode_voucher');
            $status         = $this->request->getPost('status');
            $lokasi         = $this->request->getPost('lokasi');
            $deskripsi      = $this->request->getPost('deskripsi');
            $fasilitas      = $this->request->getPost('fasilitas');
            $tanggal_mulai  = $this->request->getPost('tanggal_mulai');
            $tanggal_selesai = $this->request->getPost('tanggal_selesai');

            if (!empty($tanggal_mulai) && !empty($tanggal_selesai) && $tanggal_selesai < $tanggal_mulai) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai']);
            }

            if (empty($id)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'ID tidak valid']);
            }

            $paketLama = $this->m_paket->find($id);
            
            if (!$paketLama) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Data paket tidak ditemukan']);
            }

            $data = [
                'nama_paket'    => strtoupper($nama_paket),
                'durasi_bulan'  => $durasi_bulan,
                'harga'         => $harga,
                'diskon'        => $diskon,
                'kode_voucher'  => strtoupper($kode_voucher),
                'status'        => $status,
                'lokasi'        => !empty($lokasi) ? strtolower(trim($lokasi)) : null,
                'tanggal_mulai' => !empty($tanggal_mulai) ? $tanggal_mulai : null,
                'tanggal_selesai' => !empty($tanggal_selesai) ? $tanggal_selesai : null,
                'deskripsi'     => $deskripsi,
                'fasilitas'     => $fasilitas,
            ];

            try {
                $res = $this->m_paket->update($id, $data);
                
                if ($res !== false) {
                    return $this->response->setJSON(['sukses' => true]);
                } else {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Gagal mengupdate data']);
                }
            } catch (\Exception $e) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Error: ' . $e->getMessage()]);
            }
        }
    }

    public function aktifkan()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $data = ['status' => 'aktif'];
            $this->m_paket->update($id, $data);
            $msg = ['sukses' => 'Paket telah diaktifkan.'];
            echo json_encode($msg);
        } else {
            exit('Request Error');
        }
    }

    public function nonaktifkan()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $data = ['status' => 'non-aktif'];
            $this->m_paket->update($id, $data);
            $msg = ['sukses' => 'Paket telah dinonaktifkan.'];
            echo json_encode($msg);
        } else {
            exit('Request Error');
        }
    }

    public function delete()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            
            $paket = $this->m_paket->find($id);
            
            if ($paket) {
                $res = $this->m_paket->delete($id);
                
                if ($res) {
                    $msg = ['sukses' => 'Data paket telah dihapus.'];
                } else {
                    $msg = ['gagal' => 'Gagal menghapus data.'];
                }
            } else {
                $msg = ['gagal' => 'Data tidak ditemukan.'];
            }
            
            echo json_encode($msg);
        } else {
            exit('Request Error');
        }
    }
}
