<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PendaftaranModel;
use App\Models\PesertaModel;

class PendaftaranAdmin extends BaseController
{
    protected $pendaftaranModel;
    protected $pesertaModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->pesertaModel = new PesertaModel();
    }

    // Halaman pendaftar baru
    public function baru()
    {
        $data = [
            'title' => 'Pendaftar Baru',
            'active' => 'pendaftaran_baru',
        ];

        return view('admin/pendaftaran/baru', $data);
    }

    // Get data pendaftar baru via AJAX
    public function getData()
    {
        $this->pendaftaranModel->where('status_verifikasi', 'pending');
        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $res = $this->pendaftaranModel->orderBy('created_at', 'DESC')
            ->findAll();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Foto
                if (!empty($key['foto'])) {
                    $foto = "<img src='" . base_url('uploads/pendaftaran/' . $key['foto']) . "' alt='foto' class='rounded' style='width:50px; height:50px; object-fit:cover;'>";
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
                                        <small class='text-muted'><i class='fa fa-envelope'></i> {$key['email']}</small>
                                    </div>
                                </div>
                              </div>",
                    'col3' => "<div>
                                <div><i class='fa fa-phone'></i> {$key['no_telepon']}</div>
                                <div><small class='text-muted'>{$key['jenis_kelamin']}, " . date('d/m/Y', strtotime($key['tanggal_lahir'])) . "</small></div>
                              </div>",
                    'col4' => "<div class='text-center'>" . date('d/m/Y H:i', strtotime($key['created_at'])) . "</div>",
                    'col5' => "<div class='text-center'>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnDetail(\"{$key['id']}\")' title='Detail'><i class='fa fa-eye'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-success' onclick='_btnSetujui(\"{$key['id']}\",\"{$key['nama_lengkap']}\")' title='Setujui'><i class='fa fa-check'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-danger' onclick='_btnTolak(\"{$key['id']}\",\"{$key['nama_lengkap']}\")' title='Tolak'><i class='fa fa-times'></i></button>
                              </div>"
                );
            }
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }

    // Halaman pendaftar disetujui
    public function disetujui()
    {
        $data = [
            'title' => 'Pendaftar Disetujui',
            'active' => 'pendaftaran_disetujui',
        ];

        return view('admin/pendaftaran/disetujui', $data);
    }

    // Get data pendaftar disetujui via AJAX
    public function getDataDisetujui()
    {
        $this->pendaftaranModel->where('status_verifikasi', 'disetujui');
        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $res = $this->pendaftaranModel->orderBy('updated_at', 'DESC')
            ->findAll();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Foto
                if (!empty($key['foto'])) {
                    $foto = "<img src='" . base_url('uploads/pendaftaran/' . $key['foto']) . "' alt='foto' class='rounded' style='width:50px; height:50px; object-fit:cover;'>";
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
                                        <small class='text-muted'><i class='fa fa-envelope'></i> {$key['email']}</small>
                                    </div>
                                </div>
                              </div>",
                    'col3' => "<div>
                                <div><i class='fa fa-phone'></i> {$key['no_telepon']}</div>
                                <div><small class='text-muted'>{$key['jenis_kelamin']}, " . date('d/m/Y', strtotime($key['tanggal_lahir'])) . "</small></div>
                              </div>",
                    'col4' => "<div class='text-center'>" . date('d/m/Y H:i', strtotime($key['updated_at'])) . "</div>",
                    'col5' => "<div class='text-center'>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnDetail(\"{$key['id']}\")' title='Detail'><i class='fa fa-eye'></i></button>
                              </div>"
                );
            }
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }

    // Halaman pendaftar ditolak
    public function ditolak()
    {
        $data = [
            'title' => 'Pendaftar Ditolak',
            'active' => 'pendaftaran_ditolak',
        ];

        return view('admin/pendaftaran/ditolak', $data);
    }

    // Get data pendaftar ditolak via AJAX
    public function getDataDitolak()
    {
        $this->pendaftaranModel->where('status_verifikasi', 'ditolak');
        apply_lokasi_scope($this->pendaftaranModel, 'lokasi');
        $res = $this->pendaftaranModel->orderBy('updated_at', 'DESC')
            ->findAll();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Foto
                if (!empty($key['foto'])) {
                    $foto = "<img src='" . base_url('uploads/pendaftaran/' . $key['foto']) . "' alt='foto' class='rounded' style='width:50px; height:50px; object-fit:cover;'>";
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
                                        <small class='text-muted'><i class='fa fa-envelope'></i> {$key['email']}</small>
                                    </div>
                                </div>
                              </div>",
                    'col3' => "<div>
                                <div><i class='fa fa-phone'></i> {$key['no_telepon']}</div>
                                <div><small class='text-muted'>{$key['jenis_kelamin']}, " . date('d/m/Y', strtotime($key['tanggal_lahir'])) . "</small></div>
                              </div>",
                    'col4' => "<div><small>" . esc($key['catatan_admin']) . "</small></div>",
                    'col5' => "<div class='text-center'>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnDetail(\"{$key['id']}\")' title='Detail'><i class='fa fa-eye'></i></button>
                              </div>"
                );
            }
        }

        $ret = ['data' => $output];
        return $this->response->setJSON($ret);
    }

    // Detail pendaftaran
    public function getDetail()
    {
        $id = $this->request->getPost('id');
        $pendaftaran = $this->pendaftaranModel->find($id);

        if (!$pendaftaran) {
            return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
        }

        $data = [
            'pendaftaran' => $pendaftaran
        ];

        return view('admin/pendaftaran/detail_form', $data);
    }

    // Detail pendaftaran (old method for direct access)
    public function detail($id)
    {
        $pendaftaran = $this->pendaftaranModel->find($id);

        if (!$pendaftaran) {
            return redirect()->to('/admin/pendaftaran/baru')->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Pendaftaran',
            'active' => 'pendaftaran_baru',
            'pendaftaran' => $pendaftaran
        ];

        return view('admin/pendaftaran/detail', $data);
    }

    // Setujui pendaftaran (otomatis buat akun peserta)
    public function setujui($id)
    {
        $pendaftaran = $this->pendaftaranModel->find($id);

        if (!$pendaftaran) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        // Generate username dari email (bagian sebelum @)
        $username = $this->generatePesertaUsername($pendaftaran['email'], (int) $id);
        $password = '123456'; // Password default

        // Buat akun peserta
        $dataPeserta = [
            'pendaftaran_id' => $id,
            'username' => $username,
            'password' => $password,
            'nama_lengkap' => $pendaftaran['nama_lengkap'],
            'email' => $pendaftaran['email'],
            'no_telepon' => $pendaftaran['no_telepon'],
            'no_telepon_wali_murid' => $pendaftaran['no_telepon_wali_murid'] ?? null,
            'tanggal_lahir' => $pendaftaran['tanggal_lahir'],
            'jenis_kelamin' => $pendaftaran['jenis_kelamin'],
            'lokasi' => $pendaftaran['lokasi'] ?? null,
            'alamat' => $pendaftaran['alamat'],
            'catatan_riwayat_penyakit' => $pendaftaran['catatan_riwayat_penyakit'] ?? null,
            'foto' => $pendaftaran['foto'],
            'status' => 'aktif'
        ];

        // Simpan data peserta (tanpa hash password, biarkan plain text)
        $this->pesertaModel->skipValidation(false);
        $this->pesertaModel->allowCallbacks(false); // Nonaktifkan callback hashPassword

        try {
            $pesertaInserted = $this->pesertaModel->insert($dataPeserta);
        } catch (\Throwable $e) {
            $this->pesertaModel->allowCallbacks(true);
            log_message('error', 'Gagal membuat akun peserta untuk pendaftaran {id}: {message}', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal membuat akun peserta: ' . $e->getMessage()
            ]);
        }

        $this->pesertaModel->allowCallbacks(true); // Aktifkan kembali callback

        if ($pesertaInserted) {
            // Update status pendaftaran
            $this->pendaftaranModel->updateStatus($id, 'disetujui', 'Pendaftaran disetujui oleh admin');

            // Format nomor telepon untuk WhatsApp (hilangkan karakter non-digit)
            $noTelepon = preg_replace('/[^0-9]/', '', $pendaftaran['no_telepon']);

            // Jika diawali 0, ganti dengan 62
            if (substr($noTelepon, 0, 1) == '0') {
                $noTelepon = '62' . substr($noTelepon, 1);
            }

            // Buat pesan WhatsApp
            $pesan = "Selamat! Pendaftaran Anda di CV Pusat Latihan Jasmani telah disetujui.\n\n";
            $pesan .= "Detail Login:\n";
            $pesan .= "Username: {$username}\n";
            $pesan .= "Password: {$password}\n\n";
            $pesan .= "Silakan login di: http://localhost:8080/login untuk memilih paket latihan yang tersedia.\n\n";
            $pesan .= "Terima kasih!";

            // Return JSON dengan URL WhatsApp
            $waUrl = 'https://wa.me/' . $noTelepon . '?text=' . urlencode($pesan);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pendaftaran berhasil disetujui',
                'wa_url' => $waUrl
            ]);
        } else {
            $errors = $this->pesertaModel->errors();
            $message = !empty($errors)
                ? 'Gagal membuat akun peserta: ' . implode(', ', $errors)
                : 'Gagal membuat akun peserta';

            log_message('error', 'Gagal membuat akun peserta untuk pendaftaran {id}: {message}', [
                'id' => $id,
                'message' => $message,
            ]);

            return $this->response->setJSON([
                'success' => false,
                'message' => $message
            ]);
        }
    }

    private function generatePesertaUsername(string $email, int $pendaftaranId): string
    {
        $baseUsername = strtolower(explode('@', $email)[0] ?? '');
        $baseUsername = preg_replace('/[^a-z0-9_]/', '', $baseUsername) ?: 'peserta';

        if (strlen($baseUsername) < 5) {
            $baseUsername .= $pendaftaranId;
        }

        if (strlen($baseUsername) < 5) {
            $baseUsername = str_pad($baseUsername, 5, '0');
        }

        $baseUsername = substr($baseUsername, 0, 90);
        $pesertaTable = db_connect()->table('peserta');
        $username = $baseUsername;
        $counter = 1;

        while ($pesertaTable->where('username', $username)->countAllResults() > 0) {
            $suffix = '_' . $pendaftaranId . ($counter > 1 ? '_' . $counter : '');
            $username = substr($baseUsername, 0, 100 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $username;
    }

    // Tolak pendaftaran
    public function tolak($id)
    {
        $catatan = $this->request->getPost('catatan_admin');

        if ($this->pendaftaranModel->updateStatus($id, 'ditolak', $catatan)) {
            return redirect()->to('/admin/pendaftaran/baru')->with('success', 'Pendaftaran berhasil ditolak');
        } else {
            return redirect()->back()->with('error', 'Gagal menolak pendaftaran');
        }
    }

    // Hapus data pendaftaran
    public function hapus($id)
    {
        if ($this->pendaftaranModel->delete($id)) {
            return redirect()->back()->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus data');
        }
    }
}
