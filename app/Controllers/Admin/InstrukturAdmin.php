<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InstrukturModel;

class InstrukturAdmin extends BaseController
{
    protected $m_instruktur;

    public function __construct()
    {
        $this->m_instruktur = new InstrukturModel();
    }

    public function index()
    {
        $data = [
            'title' => 'instruktur',
            'active' => 'instruktur',
        ];
        return view('admin/instruktur/index', $data);
    }

    public function getData()
    {
        apply_lokasi_scope($this->m_instruktur, 'lokasi_pelatihan');
        $res = $this->m_instruktur->orderBy('id', 'DESC')
            ->findAll();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Status badge
                if ($key['status'] == 'aktif') {
                    $status = "<span class='badge badge-success'><i class='fa fa-check-circle'></i> Aktif</span>";
                    $btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-danger' onclick='_nonaktifkan(\"{$key['id']}\",\"{$key['nama_lengkap']}\")'><i class='fa fa-times-circle'></i></button>";
                } else {
                    $status = "<span class='badge badge-danger'><i class='fa fa-ban'></i> Non-Aktif</span>";
                    $btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-success' onclick='_aktifkan(\"{$key['id']}\",\"{$key['nama_lengkap']}\")'><i class='fa fa-check'></i></button>";
                }
                // Foto
                if (!empty($key['foto'])) {
                    $foto = "<img src='" . base_url('assets-admin/foto-instruktur/' . $key['foto']) . "' alt='foto' class='rounded' style='width:50px; height:50px; object-fit:cover;'>";
                } else {
                    $foto = "<img src='" . base_url('assets-admin/images/author/avatar.png') . "' alt='foto' class='rounded' style='width:50px; height:50px; object-fit:cover;'>";
                }

                $output[] = array(
                    'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                    'col2' => "<div>
                                <div class='d-flex align-items-center'>
                                    {$foto}
                                    <div class='ml-3'>
                                        <h6 class='mb-0'>{$key['nama_lengkap']}</h6>
                                        <small class='text-muted'>{$key['spesialisasi']}</small>
                                    </div>
                                </div>
                              </div>",
                    'col3' => "<div>
                                <div><i class='fa fa-envelope'></i> {$key['email']}</div>
                                <div><i class='fa fa-phone'></i> {$key['no_telepon']}</div>
                              </div>",
                    'col4' => "<div class='text-center'>{$status}</div>",
                    'col5' => "<div class='text-center'>
                                {$btnStatus}
                                <button type='button' class='btn btn-rounded btn-xs btn-warning' onclick='_btnDelete(\"{$key['id']}\",\"{$key['nama_lengkap']}\")'><i class='fa fa-trash'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnEdit(\"{$key['id']}\",\"{$key['nama_lengkap']}\")'><i class='fa fa-edit'></i></button>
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
                        <h6 class='text-uppercase text-bold text-14 mg-b-0'>Form Data Instruktur</h6>
                        <small>Semua kolom yang bertanda (<b class='text-danger'>*</b>) harus diisi.</small>
                    </div>
                    <div class='card-body'>
                        <form id='formInput' method='post' enctype='multipart/form-data'>
                            <input type='hidden' name='$csrfToken' value='$csrfHash'>
                            <input type='hidden' name='id' id='id'>
                            <input type='hidden' name='old_foto' id='old_foto'>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='nama_lengkap'><b>Nama Lengkap:</b> <span class='text-danger'>*</span></label>
                                        <input type='text' class='form-control' id='nama_lengkap' name='nama_lengkap' placeholder='Masukkan Nama Lengkap' required>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='email'><b>Email:</b> <span class='text-danger'>*</span></label>
                                        <input type='email' class='form-control' id='email' name='email' placeholder='Masukkan Email' required>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='no_telepon'><b>No. Telepon:</b> <span class='text-danger'>*</span></label>
                                        <input type='text' class='form-control' id='no_telepon' name='no_telepon' placeholder='Masukkan No. Telepon' required>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='spesialisasi'><b>Spesialisasi:</b> <span class='text-danger'>*</span></label>
                                        <input type='text' class='form-control' id='spesialisasi' name='spesialisasi' placeholder='Contoh: Fitness, Yoga, Renang' required>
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
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='foto'><b>Foto:</b></label>
                                        <input type='file' class='form-control' id='foto' name='foto' accept='image/*' onchange='previewFoto(this)'>
                                        <small class='text-muted'>Format: JPG, PNG, JPEG (Max: 2MB)</small>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='username'><b>Username:</b> <span class='text-muted'>(untuk login)</span></label>
                                        <input type='text' class='form-control' id='username' name='username' placeholder='Masukkan Username'>
                                        <small class='text-muted'>Username harus unik. Kosongkan jika tidak perlu akses login.</small>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='password'><b>Password:</b> <span class='text-muted'>(untuk login)</span></label>
                                        <input type='password' class='form-control' id='password' name='password' placeholder='Masukkan Password'>
                                        <small class='text-muted'>Kosongkan jika tidak ingin mengubah password.</small>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                             <div class='col-6'>
                                    <div class='form-group'>
                                        <label for='lokasi'><b>Lokasi:</b> <span class='text-danger'>*</span></label>
                                        <select name='lokasi_pelatihan' id='lokasi_pelatihan' class='form-control' required>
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
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='pengalaman'><b>Pengalaman:</b></label>
                                        <textarea class='form-control' id='pengalaman' name='pengalaman' rows='3' placeholder='Contoh: 5 tahun sebagai pelatih fitness profesional, tersertifikasi...'></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div id='preview-foto' class='text-center mb-3' style='display:none;'>
                                        <img id='preview-img' src='' alt='Preview' style='max-width:200px; max-height:200px; object-fit:cover; border:2px solid #ddd; border-radius:5px;'>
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
                        
                        function previewFoto(input) {
                            if (input.files && input.files[0]) {
                                var reader = new FileReader();
                                reader.onload = function(e) {
                                    $('#preview-img').attr('src', e.target.result);
                                    $('#preview-foto').show();
                                }
                                reader.readAsDataURL(input.files[0]);
                            }
                        }
                    </script>";

            return $this->response->setBody($ret);
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function insert_data()
    {
        if ($this->request->isAJAX()) {
            $nama_lengkap = $this->request->getPost('nama_lengkap');
            $email = $this->request->getPost('email');
            $no_telepon = $this->request->getPost('no_telepon');
            $spesialisasi = $this->request->getPost('spesialisasi');
            $lokasi_pelatihan = $this->request->getPost('lokasi_pelatihan');
            $status = $this->request->getPost('status');
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');
            $pengalaman = $this->request->getPost('pengalaman');

            // Cek apakah email sudah ada
            $cekEmail = $this->m_instruktur->where('email', $email)
                ->first();

            if ($cekEmail) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Email sudah terdaftar']);
            }

            // Cek apakah username sudah ada (jika diisi)
            if (!empty($username)) {
                $cekUsername = $this->m_instruktur->where('username', $username)->first();
                if ($cekUsername) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Username sudah digunakan']);
                }
            }

            // Handle upload foto
            $fotoName = null;
            $foto = $this->request->getFile('foto');

            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                // Validasi file
                $validationRule = [
                    'foto' => [
                        'rules' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                    ],
                ];

                if (!$this->validate($validationRule)) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'File foto tidak valid. Maksimal 2MB (JPG, PNG, JPEG)']);
                }

                // Generate nama file unik
                $fotoName = time() . '_' . $foto->getRandomName();
                // Pindahkan file ke folder
                $foto->move(FCPATH . 'assets-admin/foto-instruktur', $fotoName);
            }

            $data = [
                'nama_lengkap' => strtoupper($nama_lengkap),
                'email' => $email,
                'no_telepon' => $no_telepon,
                'spesialisasi' => strtoupper($spesialisasi),
                'lokasi_pelatihan' => strtolower($lokasi_pelatihan),
                'status' => $status,
                'foto' => $fotoName,
                'username' => !empty($username) ? $username : null,
                'password' => !empty($password) ? $password : '123456',
                'pengalaman' => $pengalaman,
            ];

            try {
                $res = $this->m_instruktur->insert($data);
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
            $data = $this->m_instruktur->find($id);
            echo json_encode($data);
        } else {
            exit('Request Error');
        }
    }

    public function update_data()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $nama_lengkap = $this->request->getPost('nama_lengkap');
            $email = $this->request->getPost('email');
            $no_telepon = $this->request->getPost('no_telepon');
            $spesialisasi = $this->request->getPost('spesialisasi');
            $lokasi_pelatihan = $this->request->getPost('lokasi_pelatihan');
            $status = $this->request->getPost('status');
            $old_foto = $this->request->getPost('old_foto');
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');
            $pengalaman = $this->request->getPost('pengalaman');

            // Validasi ID harus ada
            if (empty($id)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'ID tidak valid']);
            }

            // Ambil data instruktur yang sedang diedit
            $instrukturLama = $this->m_instruktur->find($id);

            if (!$instrukturLama) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Data instruktur tidak ditemukan']);
            }

            // Cek apakah email sudah digunakan oleh instruktur lain (hanya jika email diubah)
            if (strtolower(trim($email)) != strtolower(trim($instrukturLama['email']))) {
                $cekEmail = $this->m_instruktur->where('email', $email)->first();

                if ($cekEmail) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Email sudah digunakan oleh instruktur lain']);
                }
            }

            // Cek apakah username sudah digunakan oleh instruktur lain (jika diisi dan berbeda)
            if (!empty($username) && strtolower(trim($username)) != strtolower(trim($instrukturLama['username']))) {
                $cekUsername = $this->m_instruktur->where('username', $username)
                    ->where('id !=', $id)
                    ->first();
                if ($cekUsername) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'Username sudah digunakan oleh instruktur lain']);
                }
            }

            // Handle upload foto baru
            $fotoName = $old_foto;
            $foto = $this->request->getFile('foto');

            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                // Validasi file
                $validationRule = [
                    'foto' => [
                        'rules' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                    ],
                ];

                if (!$this->validate($validationRule)) {
                    return $this->response->setJSON(['gagal' => true, 'message' => 'File foto tidak valid. Maksimal 2MB (JPG, PNG, JPEG)']);
                }

                // Hapus foto lama jika ada
                if ($old_foto && file_exists(FCPATH . 'assets-admin/foto-instruktur/' . $old_foto)) {
                    unlink(FCPATH . 'assets-admin/foto-instruktur/' . $old_foto);
                }

                // Generate nama file unik
                $fotoName = time() . '_' . $foto->getRandomName();
                // Pindahkan file ke folder
                $foto->move(FCPATH . 'assets-admin/foto-instruktur', $fotoName);
            }

            $data = [
                'nama_lengkap' => strtoupper($nama_lengkap),
                'email' => $email,
                'no_telepon' => $no_telepon,
                'spesialisasi' => strtoupper($spesialisasi),
                'lokasi_pelatihan' => strtolower($lokasi_pelatihan),
                'status' => $status,
                'foto' => $fotoName,
                'pengalaman' => $pengalaman,
            ];

            // Tambahkan username jika diisi
            if (!empty($username)) {
                $data['username'] = $username;
            }

            // Tambahkan password jika diisi (untuk update password)
            // Jika kosong, tidak update password (tetap pakai password lama)
            // KECUALI jika instruktur belum punya password sama sekali, maka set default 123456
            if (!empty($password)) {
                $data['password'] = $password;
            } elseif (empty($instrukturLama['password'])) {
                // Instruktur belum punya password, set default
                $data['password'] = '123456';
            }

            try {
                $res = $this->m_instruktur->update($id, $data);

                // CodeIgniter 4 update() returns true/false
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
            $this->m_instruktur->update($id, $data);
            $msg = ['sukses' => 'Instruktur telah diaktifkan.'];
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
            $this->m_instruktur->update($id, $data);
            $msg = ['sukses' => 'Instruktur telah dinonaktifkan.'];
            echo json_encode($msg);
        } else {
            exit('Request Error');
        }
    }

    public function delete()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');

            // Ambil data instruktur untuk hapus foto
            $instruktur = $this->m_instruktur->find($id);

            if ($instruktur) {
                // Hapus foto jika ada
                if (!empty($instruktur['foto']) && file_exists(FCPATH . 'assets-admin/foto-instruktur/' . $instruktur['foto'])) {
                    unlink(FCPATH . 'assets-admin/foto-instruktur/' . $instruktur['foto']);
                }

                // Hapus data
                $res = $this->m_instruktur->delete($id);

                if ($res) {
                    $msg = ['sukses' => 'Data instruktur telah dihapus.'];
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
