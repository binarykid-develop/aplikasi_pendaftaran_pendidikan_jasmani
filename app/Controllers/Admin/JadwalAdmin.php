<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JadwalModel;
use App\Models\InstrukturModel;

class JadwalAdmin extends BaseController
{
    protected $m_jadwal;
    protected $m_instruktur;

    protected $lokasiLabels = [
        'palembang'       => 'Palembang',
        'bangka_belitung' => 'Bangka Belitung',
        'jambi'           => 'Jambi',
        'bengkulu'        => 'Bengkulu',
    ];

    public function __construct()
    {
        $this->m_jadwal = new JadwalModel();
        $this->m_instruktur = new InstrukturModel();
    }

    public function index()
    {
        $data = [
            'title' => 'jadwal',
            'active' => 'jadwal',
        ];
        return view('admin/jadwal/index', $data);
    }

    public function getData()
    {
        $res = $this->m_jadwal->getJadwalWithInstruktur(scope_lokasi());

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Status badge
                if ($key['status'] == 'aktif') {
                    $status = "<span class='badge badge-success'><i class='fa fa-check-circle'></i> Aktif</span>";
                    $btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-danger' onclick='_nonaktifkan(\"{$key['id']}\",\"{$key['hari']}\")'><i class='fa fa-times-circle'></i></button>";
                } else {
                    $status = "<span class='badge badge-danger'><i class='fa fa-ban'></i> Non-Aktif</span>";
                    $btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-success' onclick='_aktifkan(\"{$key['id']}\",\"{$key['hari']}\")'><i class='fa fa-check'></i></button>";
                }

                // Format waktu
                $jamMulai = date('H:i', strtotime($key['jam_mulai']));
                $jamSelesai = date('H:i', strtotime($key['jam_selesai']));

                $lokasiKey = InstrukturModel::normalizeLokasi($key['lokasi'] ?? '');
                $lokasiLabel = $this->lokasiLabels[$lokasiKey] ?? ($key['lokasi'] ?: '-');

                $output[] = array(
                    'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                    'col2' => "<div>
                                <h6 class='mb-0'><span class='badge badge-primary'>{$key['hari']}</span></h6>
                                <small class='text-muted'><i class='fa fa-clock'></i> {$jamMulai} - {$jamSelesai}</small>
                              </div>",
                    'col3' => "<div>
                                <h6 class='mb-0'><i class='fa fa-map-marker-alt'></i> {$lokasiLabel}</h6>
                                <small class='text-muted'>" . ($key['keterangan'] ?: '-') . "</small>
                              </div>",
                    'col4' => "<div>
                                <i class='fa fa-user'></i> {$key['nama_instruktur']}
                              </div>",
                    'col5' => "<div class='text-center'>{$status}</div>",
                    'col6' => "<div class='text-center'>
                                {$btnStatus}
                                <button type='button' class='btn btn-rounded btn-xs btn-warning' onclick='_btnDelete(\"{$key['id']}\",\"{$key['hari']}\")'><i class='fa fa-trash'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnEdit(\"{$key['id']}\",\"{$key['hari']}\")'><i class='fa fa-edit'></i></button>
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

            // Get instruktur list (dengan lokasi untuk filter)
            $instruktur = $this->m_instruktur->where('status', 'aktif')
                ->orderBy('nama_lengkap', 'ASC')
                ->findAll();
            $instrukturOptions = '';
            foreach ($instruktur as $ins) {
                $lokasiIns = InstrukturModel::normalizeLokasi($ins['lokasi_pelatihan'] ?? '');
                $instrukturOptions .= "<option value='{$ins['id']}' data-lokasi='{$lokasiIns}'>{$ins['nama_lengkap']}</option>";
            }

            $ret = "<div class='card-header'>
                        <h6 class='text-uppercase text-bold text-14 mg-b-0'>Form Data Jadwal</h6>
                        <small>Semua kolom yang bertanda (<b class='text-danger'>*</b>) harus diisi.</small>
                    </div>
                    <div class='card-body'>
                        <form id='formInput' method='post'>
                            <input type='hidden' name='$csrfToken' value='$csrfHash'>
                            <input type='hidden' name='id' id='id'>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='hari'><b>Hari:</b> <span class='text-danger'>*</span></label>
                                        <select name='hari' id='hari' class='form-control' required>
                                            <option value='' disabled selected>-- Pilih Hari --</option>
                                            <option value='Senin'>Senin</option>
                                            <option value='Selasa'>Selasa</option>
                                            <option value='Rabu'>Rabu</option>
                                            <option value='Kamis'>Kamis</option>
                                            <option value='Jumat'>Jumat</option>
                                            <option value='Sabtu'>Sabtu</option>
                                            <option value='Minggu'>Minggu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='lokasi'><b>Lokasi:</b> <span class='text-danger'>*</span></label>
                                        <select name='lokasi' id='lokasi' class='form-control' required>
                                            <option value='' disabled selected>-- Pilih Lokasi --</option>
                                            <option value='palembang'>Palembang</option>
                                            <option value='bangka_belitung'>Bangka Belitung</option>
                                            <option value='jambi'>Jambi</option>
                                            <option value='bengkulu'>Bengkulu</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='instruktur_id'><b>Instruktur:</b> <span class='text-danger'>*</span></label>
                                        <select name='instruktur_id' id='instruktur_id' class='form-control' required disabled>
                                            <option value='' disabled selected>-- Pilih Lokasi terlebih dahulu --</option>
                                            {$instrukturOptions}
                                        </select>
                                        <small class='text-muted'>Hanya instruktur pada lokasi yang dipilih yang dapat di-mapping ke jadwal ini.</small>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='jam_mulai'><b>Jam Mulai:</b> <span class='text-danger'>*</span></label>
                                        <input type='time' class='form-control' id='jam_mulai' name='jam_mulai' required>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='jam_selesai'><b>Jam Selesai:</b> <span class='text-danger'>*</span></label>
                                        <input type='time' class='form-control' id='jam_selesai' name='jam_selesai' required>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='keterangan'><b>Keterangan:</b></label>
                                        <textarea class='form-control' id='keterangan' name='keterangan' rows='3' placeholder='Keterangan tambahan'></textarea>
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
                            <button type='button' class='btn btn-primary mt-4 pr-4 pl-4' onclick='_simpanData()'>Submit</button>
                            <button type='button' class='btn btn-secondary mt-4 ml-2' id='btnCancelForm'>Batal</button>
                        </form>
                    </div>";
            $ret .= "<script>
                        $('#btnCancelForm').click(function() {
                            $('#formData').addClass('d-none').html('');
                            $('#viewData').removeClass('d-none');
                        });

                        function filterInstrukturByLokasi(keepSelection) {
                            var lokasi = $('#lokasi').val();
                            var insSelect = $('#instruktur_id');
                            var current = keepSelection ? insSelect.val() : '';
                            var matchCurrent = false;

                            if (!lokasi) {
                                insSelect.prop('disabled', true);
                                insSelect.find('option').each(function() {
                                    if ($(this).val() !== '') {
                                        $(this).prop('hidden', true).prop('disabled', true);
                                    }
                                });
                                insSelect.val('');
                                return;
                            }

                            insSelect.prop('disabled', false);
                            insSelect.find('option').each(function() {
                                if ($(this).val() === '') return;
                                if ($(this).attr('data-lokasi') === lokasi) {
                                    $(this).prop('hidden', false).prop('disabled', false);
                                    if ($(this).val() === current) matchCurrent = true;
                                } else {
                                    $(this).prop('hidden', true).prop('disabled', true);
                                }
                            });

                            if (!matchCurrent) {
                                insSelect.val('');
                            }
                        }

                        $('#lokasi').on('change', function() {
                            filterInstrukturByLokasi(false);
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
            $hari           = $this->request->getPost('hari');
            $jam_mulai      = $this->request->getPost('jam_mulai');
            $jam_selesai    = $this->request->getPost('jam_selesai');
            $lokasi         = InstrukturModel::normalizeLokasi($this->request->getPost('lokasi'));
            $keterangan     = $this->request->getPost('keterangan');
            $instruktur_id  = $this->request->getPost('instruktur_id');
            $status         = $this->request->getPost('status');

            if (!$this->isInstrukturInLokasi($instruktur_id, $lokasi)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Instruktur yang dipilih tidak berada di lokasi tersebut']);
            }

            $data = [
                'hari'          => $hari,
                'jam_mulai'     => $jam_mulai,
                'jam_selesai'   => $jam_selesai,
                'lokasi'        => $lokasi,
                'keterangan'    => $keterangan,
                'instruktur_id' => $instruktur_id,
                'status'        => $status,
            ];

            try {
                $res = $this->m_jadwal->insert($data);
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
            $data = $this->m_jadwal->find($id);
            echo json_encode($data);
        } else {
            exit('Request Error');
        }
    }

    public function update_data()
    {
        if ($this->request->isAJAX()) {
            $id             = $this->request->getPost('id');
            $hari           = $this->request->getPost('hari');
            $jam_mulai      = $this->request->getPost('jam_mulai');
            $jam_selesai    = $this->request->getPost('jam_selesai');
            $lokasi         = InstrukturModel::normalizeLokasi($this->request->getPost('lokasi'));
            $keterangan     = $this->request->getPost('keterangan');
            $instruktur_id  = $this->request->getPost('instruktur_id');
            $status         = $this->request->getPost('status');

            if (empty($id)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'ID tidak valid']);
            }

            $jadwalLama = $this->m_jadwal->find($id);
            
            if (!$jadwalLama) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Data jadwal tidak ditemukan']);
            }

            if (!$this->isInstrukturInLokasi($instruktur_id, $lokasi)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Instruktur yang dipilih tidak berada di lokasi tersebut']);
            }

            $data = [
                'hari'          => $hari,
                'jam_mulai'     => $jam_mulai,
                'jam_selesai'   => $jam_selesai,
                'lokasi'        => $lokasi,
                'keterangan'    => $keterangan,
                'instruktur_id' => $instruktur_id,
                'status'        => $status,
            ];

            try {
                $res = $this->m_jadwal->update($id, $data);
                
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
            $this->m_jadwal->update($id, $data);
            $msg = ['sukses' => 'Jadwal telah diaktifkan.'];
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
            $this->m_jadwal->update($id, $data);
            $msg = ['sukses' => 'Jadwal telah dinonaktifkan.'];
            echo json_encode($msg);
        } else {
            exit('Request Error');
        }
    }

    public function delete()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            
            $jadwal = $this->m_jadwal->find($id);
            
            if ($jadwal) {
                $res = $this->m_jadwal->delete($id);
                
                if ($res) {
                    $msg = ['sukses' => 'Data jadwal telah dihapus.'];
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

    /**
     * Pastikan instruktur yang dipilih benar-benar berada di lokasi jadwal.
     */
    private function isInstrukturInLokasi($instrukturId, string $lokasi): bool
    {
        if (empty($instrukturId) || $lokasi === '') {
            return false;
        }

        $instruktur = $this->m_instruktur->find($instrukturId);

        if (!$instruktur) {
            return false;
        }

        return InstrukturModel::normalizeLokasi($instruktur['lokasi_pelatihan'] ?? '') === $lokasi;
    }
}
