<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;
use App\Models\GaleriFotoModel;

class GaleriAdmin extends BaseController
{
    protected $m_galeri;
    protected $m_galeri_foto;

    public function __construct()
    {
        $this->m_galeri = new GaleriModel();
        $this->m_galeri_foto = new GaleriFotoModel();
    }

    public function index()
    {
        $data = [
            'title' => 'galeri',
            'active' => 'galeri',
        ];
        return view('admin/galeri/index', $data);
    }

    public function getData()
    {
        $res = $this->m_galeri->orderBy('id', 'DESC')->findAll();

        $nomor = 1;
        $output = [];

        if (count($res) > 0) {
            foreach ($res as $key) {
                // Get photos count
                $fotoCount = $this->m_galeri_foto->where('galeri_id', $key['id'])->countAllResults();
                
                // Get first photo for thumbnail
                $firstFoto = $this->m_galeri_foto->where('galeri_id', $key['id'])->first();
                $thumbnail = $firstFoto ? base_url('assets-admin/foto-galeri/' . $firstFoto['foto']) : base_url('assets-admin/images/author/avatar.png');

                $output[] = array(
                    'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
                    'col2' => "<div class='text-center'><img src='{$thumbnail}' alt='Thumbnail' style='width:80px; height:60px; object-fit:cover; border-radius:5px;'></div>",
                    'col3' => "<div>
                                <h6 class='mb-0'>{$key['judul']}</h6>
                                <small class='text-muted'><i class='fa fa-images'></i> {$fotoCount} Foto</small>
                              </div>",
                    'col4' => "<div>" . (strlen($key['keterangan']) > 100 ? substr($key['keterangan'], 0, 100) . '...' : $key['keterangan']) . "</div>",
                    'col5' => "<div class='text-center'>
                                <button type='button' class='btn btn-rounded btn-xs btn-primary' onclick='_btnView(\"{$key['id']}\",\"{$key['judul']}\")'><i class='fa fa-eye'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnEdit(\"{$key['id']}\",\"{$key['judul']}\")'><i class='fa fa-edit'></i></button>
                                <button type='button' class='btn btn-rounded btn-xs btn-warning' onclick='_btnDelete(\"{$key['id']}\",\"{$key['judul']}\")'><i class='fa fa-trash'></i></button>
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
                        <h6 class='text-uppercase text-bold text-14 mg-b-0'>Form Data Galeri</h6>
                        <small>Semua kolom yang bertanda (<b class='text-danger'>*</b>) harus diisi.</small>
                    </div>
                    <div class='card-body'>
                        <form id='formInput' method='post' enctype='multipart/form-data'>
                            <input type='hidden' name='$csrfToken' value='$csrfHash'>
                            <input type='hidden' name='id' id='id'>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='judul'><b>Judul:</b> <span class='text-danger'>*</span></label>
                                        <input type='text' class='form-control' id='judul' name='judul' placeholder='Contoh: Kegiatan Pelatihan 2024' required>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='keterangan'><b>Keterangan:</b></label>
                                        <textarea class='form-control' id='keterangan' name='keterangan' rows='4' placeholder='Deskripsi atau keterangan galeri'></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class='form-group'>
                                        <label for='foto'><b>Upload Foto:</b> <span class='text-danger'>*</span></label>
                                        <input type='file' class='form-control' id='foto' name='foto[]' multiple accept='image/jpeg,image/png,image/jpg'>
                                        <small class='text-muted'>Pilih beberapa foto sekaligus (JPG, JPEG, PNG). Maksimal 2MB per foto.</small>
                                        <div id='previewContainer' class='mt-3 row'></div>
                                    </div>
                                </div>
                            </div>
                            <div class='row' id='existingPhotos' style='display:none;'>
                                <div class='col-12'>
                                    <label><b>Foto yang Sudah Ada:</b></label>
                                    <div id='existingPhotosContainer' class='row'></div>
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
                        
                        // Preview images before upload
                        $('#foto').on('change', function(e) {
                            var files = e.target.files;
                            $('#previewContainer').html('');
                            
                            if(files.length > 0) {
                                for(var i = 0; i < files.length; i++) {
                                    var file = files[i];
                                    var reader = new FileReader();
                                    
                                    reader.onload = function(e) {
                                        var img = '<div class=\"col-md-2 col-4 mb-3\">' +
                                                  '<img src=\"' + e.target.result + '\" class=\"img-fluid\" style=\"width:100%; height:120px; object-fit:cover; border-radius:5px;\">' +
                                                  '</div>';
                                        $('#previewContainer').append(img);
                                    }
                                    
                                    reader.readAsDataURL(file);
                                }
                            }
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
            $judul = $this->request->getPost('judul');
            $keterangan = $this->request->getPost('keterangan');
            $files = $this->request->getFileMultiple('foto');

            // Validate at least one photo
            if (empty($files) || !$files[0]->isValid()) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Minimal upload 1 foto']);
            }

            $data = [
                'judul' => $judul,
                'keterangan' => $keterangan,
            ];

            try {
                // Insert galeri data
                $galeriId = $this->m_galeri->insert($data);
                
                if ($galeriId) {
                    // Create directory if not exists
                    $uploadPath = FCPATH . 'assets-admin/foto-galeri/';
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }

                    // Upload multiple photos
                    foreach ($files as $file) {
                        if ($file->isValid() && !$file->hasMoved()) {
                            // Validate file
                            $validationRules = [
                                'foto' => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                            ];

                            $newName = time() . '_' . uniqid() . '.' . $file->getExtension();
                            $file->move($uploadPath, $newName);

                            // Save to galeri_foto table
                            $this->m_galeri_foto->insert([
                                'galeri_id' => $galeriId,
                                'foto' => $newName,
                                'created_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }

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
            $data = $this->m_galeri->find($id);
            
            // Get photos
            $photos = $this->m_galeri_foto->where('galeri_id', $id)->findAll();
            $data['photos'] = $photos;
            
            echo json_encode($data);
        } else {
            exit('Request Error');
        }
    }

    public function update_data()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            $judul = $this->request->getPost('judul');
            $keterangan = $this->request->getPost('keterangan');
            $files = $this->request->getFileMultiple('foto');

            if (empty($id)) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'ID tidak valid']);
            }

            $galeriLama = $this->m_galeri->find($id);
            
            if (!$galeriLama) {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Data galeri tidak ditemukan']);
            }

            $data = [
                'judul' => $judul,
                'keterangan' => $keterangan,
            ];

            try {
                $res = $this->m_galeri->update($id, $data);
                
                // Upload new photos if any
                if (!empty($files) && $files[0]->isValid()) {
                    $uploadPath = FCPATH . 'assets-admin/foto-galeri/';
                    
                    foreach ($files as $file) {
                        if ($file->isValid() && !$file->hasMoved()) {
                            $newName = time() . '_' . uniqid() . '.' . $file->getExtension();
                            $file->move($uploadPath, $newName);

                            // Save to galeri_foto table
                            $this->m_galeri_foto->insert([
                                'galeri_id' => $id,
                                'foto' => $newName,
                                'created_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }
                }
                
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

    public function delete_foto()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            
            $foto = $this->m_galeri_foto->find($id);
            
            if ($foto) {
                // Delete file
                $filePath = FCPATH . 'assets-admin/foto-galeri/' . $foto['foto'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                
                // Delete from database
                $this->m_galeri_foto->delete($id);
                
                return $this->response->setJSON(['sukses' => true]);
            } else {
                return $this->response->setJSON(['gagal' => true, 'message' => 'Foto tidak ditemukan']);
            }
        }
    }

    public function view_photos()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getVar('id');
            $galeri = $this->m_galeri->find($id);
            $photos = $this->m_galeri_foto->where('galeri_id', $id)->findAll();
            
            $ret = "<div class='card-header'>
                        <h6 class='text-uppercase text-bold text-14 mg-b-0'>{$galeri['judul']}</h6>
                        <small>{$galeri['keterangan']}</small>
                    </div>
                    <div class='card-body'>
                        <div class='row'>";
            
            foreach ($photos as $photo) {
                $ret .= "<div class='col-md-3 col-6 mb-3'>
                            <img src='" . base_url('assets-admin/foto-galeri/' . $photo['foto']) . "' class='img-fluid' style='width:100%; height:200px; object-fit:cover; border-radius:5px;'>
                        </div>";
            }
            
            $ret .= "</div>
                        <button type='button' class='btn btn-secondary mt-3' id='btnCloseView'>Tutup</button>
                    </div>";
            
            $ret .= "<script>
                        $('#btnCloseView').click(function() {
                            $('#viewPhotos').addClass('d-none').html('');
                            $('#viewData').removeClass('d-none');
                        });
                    </script>";
            
            return $this->response->setBody($ret);
        }
    }

    public function delete()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id');
            
            $galeri = $this->m_galeri->find($id);
            
            if ($galeri) {
                // Get all photos
                $photos = $this->m_galeri_foto->where('galeri_id', $id)->findAll();
                
                // Delete all photo files
                foreach ($photos as $photo) {
                    $filePath = FCPATH . 'assets-admin/foto-galeri/' . $photo['foto'];
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
                
                // Delete galeri (will cascade delete photos from database)
                $res = $this->m_galeri->delete($id);
                
                if ($res) {
                    $msg = ['sukses' => 'Data galeri beserta foto-fotonya telah dihapus.'];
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
