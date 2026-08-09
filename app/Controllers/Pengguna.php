<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenggunaModel;

class Pengguna extends BaseController
{
	protected $m_pengguna;
	protected $session;

	public function __construct()
	{
		$this->m_pengguna = new PenggunaModel();
		// $this->session = \Config\Services::session();
		// $this->session->start();
	}

	public function index()
	{
		// if (session()->get('username') == '') {
		//     session()->setFlashdata('error', 'Anda belum login! Silahkan login terlebih dahulu');
		//     return redirect()->to(base_url('/admin'));
		// }
		$data = [
			'title' => 'pengguna',
			'active' => 'pengguna',
		];
		return view('admin/pengguna/index', $data);
	}

	public function getData()
	{
		$res = $this->m_pengguna->getPengguna();

		$nomor = 1;
		$output = []; // Inisialisasi array $output di luar loop

		if (count($res) > 0) {
			foreach ($res as $key) {
				if ($key->jenis_kelamin == 'L') {
					$jk = "<img src='" . base_url('assets-admin/images/users/male.png') . "' alt='avatar' class='rounded-circle' style='width:32px; height:32px; object-fit:cover;'>";
				} else {
					$jk = "<img src='" . base_url('assets-admin/images/users/female.png') . "' alt='avatar' class='rounded-circle' style='width:32px; height:32px; object-fit:cover;'>";
				}

				if ($key->status_user == 'active') {
					$status = "<span class='badge badge-success'><i class='fa fa-smile-o'></i></span>";
					$btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-danger' onclick='_deactive(\"$key->id\",\"$key->nama\")'><i class='fa fa-user-times'></i></button>";
				} else {
					$status = "<span class='badge badge-danger'><i class='fa fa-frown-o'></i></span>";
					$btnStatus = "<button type='button' class='btn btn-rounded btn-xs btn-success' onclick='_active(\"$key->id\",\"$key->nama\")'><i class='fa fa-user'></i></button>";
				}

				// Format level untuk display
				$levelBadge = '';
				switch($key->level) {
					case 'owner':
						$levelBadge = "<span class='badge badge-danger'>Owner</span>";
						break;
					case 'admin_pusat':
						$levelBadge = "<span class='badge badge-primary'>Admin Pusat</span>";
						break;
					case 'admin_cabang':
						$lokasiBadge = '';
						if(!empty($key->lokasi)) {
							$lokasiName = ucwords(str_replace('_', ' ', $key->lokasi));
							$lokasiBadge = " <small class='text-muted'>($lokasiName)</small>";
						}
						$levelBadge = "<span class='badge badge-warning'>Admin Cabang</span>{$lokasiBadge}";
						break;
					case 'user':
						$levelBadge = "<span class='badge badge-secondary'>User</span>";
						break;
					default:
						$levelBadge = "<span class='badge badge-info'>{$key->level}</span>";
				}

				// Tambahkan data ke dalam array $output
				$output[] = array(
					'col1' => "<div class='text-center'>" . $nomor++ . "</div>",
					'col2' => "<div>
                            <div>$jk $key->nama $status</div>
                            <div class='mt-1'>$levelBadge</div>
                           </div>",
					'col3' => "<div class='text-center'>$btnStatus
                            <button type='button' class='btn btn-rounded btn-xs btn-warning' onclick='_btnDelete(\"$key->id\",\"$key->nama\")'><i class='fa fa-trash'></i></button>
                            <button type='button' class='btn btn-rounded btn-xs btn-info' onclick='_btnEdit(\"$key->id\",\"$key->nama\")'><i class='fa fa-edit'></i></button></div>"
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
        			<h6 class='text-uppercase text-bold text-14 mg-b-0'>Form Data Pengguna</h6>
       				 <small>Semua kolom yang bertanda (<b class='text-danger'>*</b>) harus diisi.</small>
					</div>
					<div class='card-body'>
						<form id='formInput' method='post'>
							<input type='hidden' name='$csrfToken' value='$csrfHash'>
							<input type='hidden' name='id' id='id'>
								<div class='row'>
										<div class='col-4'>
											<div class='form-group'>
												<label for='nama'><b>Nama:</b> <span class='text-danger'>*</span></label>
												<input type='text' class='form-control' id='nama' name='nama' placeholder='Entri Nama' required>
											</div>
                                   		</div>
                                    	<div class='col-4'>
											<div class='form-group'>
												<label for='username'><b>Username:</b> <span class='text-danger'>*</span></label>
												<input type='text' class='form-control' id='username' name='username' placeholder='Entri Username' required>
											</div>
                                   		</div>
										<div class='col-4'>
											<div class='form-group'>
												<label for='email'><b>Email:</b> <span class='text-danger'>*</span></label>
												<input type='email' class='form-control' id='email' name='email' placeholder='Entri Email' required>
											</div>
                                   		</div>
                                </div>
								<div class='row'>
										<div class='col-4'>
											<div class='form-group'>
												<label for='jenis_kelamin'><b>Jenis Kelamin:</b> <span class='text-danger'>*</span></label>
												<select name='jenis_kelamin' id='jenis_kelamin' class='form-control'>
                                                <option disabled selected>-- Pilih Jenis Kelamin --</option>
                                                <option value='L'>Laki - Laki</option>
                                                <option value='P'>Perempuan</option>
                                            </select>
											</div>
                                   		</div>
                                    	<div class='col-4'>
											<div class='form-group'>
												<label for='telepon'><b>Telepon:</b> <span class='text-danger'>*</span></label>
												<input type='number' class='form-control' id='telepon' name='telepon' placeholder='Entri Telepon' required>
											</div>
                                   		</div>
										<div class='col-4'>
											<div class='form-group'>
												<label for='level'><b>Level:</b> <span class='text-danger'>*</span></label>
												<select name='level' id='level' class='form-control' onchange='toggleLokasi(this.value)' required>
                                                <option disabled selected>-- Pilih Level --</option>
                                                <option value='owner'>Owner</option>
                                                <option value='admin_pusat'>Admin Pusat</option>
                                                <option value='admin_cabang'>Admin Cabang</option>
                                                <option value='user'>User</option>
                                            </select>
											</div>
                                   		</div>
                                </div>
								<div class='row' id='lokasiRow' style='display:none;'>
										<div class='col-4'>
											<div class='form-group'>
												<label for='lokasi'><b>Lokasi:</b> <span class='text-danger'>*</span></label>
												<select name='lokasi' id='lokasi' class='form-control'>
                                                <option value=''>-- Pilih Lokasi --</option>
                                                <option value='palembang'>Palembang</option>
                                                <option value='jambi'>Jambi</option>
                                                <option value='bengkulu'>Bengkulu</option>
                                                <option value='bangka_belitung'>Bangka Belitung</option>
                                            </select>
											</div>
                                   		</div>
                                </div>
								<div class='row'>
								<div class='col-10'>
								<label><b>Alamat:</b> <span class='text-danger'>*</span></label>
								<textarea rows='5' id='alamat' name='alamat' class='form-control'></textarea>
								</div>
								</div>
								<button type='button' class='btn btn-primary mt-4 pr-4 pl-4' onclick='_simpanData()'>Submit</button>
								<button type='button' class='btn btn-secondary mt-4 ml-2' id='btnCancelForm'>Batal</button>
						</form>
					</div>";
			$ret .= "<script>
						function toggleLokasi(level) {
							if (level === 'admin_cabang' || level === 'user') {
								$('#lokasiRow').show();
								$('#lokasi').attr('required', true);
							} else {
								$('#lokasiRow').hide();
								$('#lokasi').attr('required', false);
								$('#lokasi').val('');
							}
						}
						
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
			$nama					= $this->request->getVar('nama');
			$username				= $this->request->getVar('username');
			$email					= $this->request->getVar('email');
			$jenis_kelamin			= $this->request->getVar('jenis_kelamin');
			$telepon				= $this->request->getVar('telepon');
			$level					= $this->request->getVar('level');
			$lokasi					= $this->request->getVar('lokasi');
			$alamat					= $this->request->getVar('alamat');


			$data = [
				'nama' 				=> strtoupper($nama),
				'username' 			=> $username,
				'email' 			=> $email,
				'jenis_kelamin' 	=> $jenis_kelamin,
				'telepon' 			=> $telepon,
				'level' 			=> $level,
				'lokasi'			=> $lokasi,
				'alamat' 			=> strtoupper($alamat),
				'password' 			=> sha1(md5('123456')),
				'created_user'		=> session()->get('id'),
				'created_dttm'		=> date('Y-m-d H:i:s')
			];
			$res = $this->m_pengguna->insertData($data);
			if ($res) {
				return $this->response->setJSON(['sukses' => true]);
			} else {
				return $this->response->setJSON(['gagal' => true]);
			}
		}
	}

	public function get_edit()
	{
		if ($this->request->isAJAX()) {
			$id		= $this->request->getVar('id');
			$data = (array) $this->m_pengguna->get_by_id($id);
			// print_r($data);
			echo json_encode($data);
		} else {
			exit('Request Error');
		}
	}
	
	public function update_data()
	{
		if ($this->request->isAJAX()) {
			$id						= $this->request->getVar('id');
			$nama					= $this->request->getVar('nama');
			$username				= $this->request->getVar('username');
			$email					= $this->request->getVar('email');
			$jenis_kelamin			= $this->request->getVar('jenis_kelamin');
			$telepon				= $this->request->getVar('telepon');
			$level					= $this->request->getVar('level');
			$lokasi					= $this->request->getVar('lokasi');
			$alamat					= $this->request->getVar('alamat');


			$data = [
				'nama' 				=> strtoupper($nama),
				'username' 			=> $username,
				'email' 			=> $email,
				'jenis_kelamin' 	=> $jenis_kelamin,
				'telepon' 			=> $telepon,
				'level' 			=> $level,
				'lokasi'			=> $lokasi,
				'alamat' 			=> strtoupper($alamat),
				'updated_user'		=> session()->get('id'),
				'updated_dttm'		=> date('Y-m-d H:i:s')
			];
			$res = $this->m_pengguna->updateData($id, $data);
			if ($res) {
				return $this->response->setJSON(['sukses' => true]);
			} else {
				return $this->response->setJSON(['gagal' => true]);
			}
		}
	}

	public function active()
	{
		if ($this->request->isAJAX()) {
			$id = $this->request->getPost('id');
			$data = ['status_user' => 'active'];
			$this->m_pengguna->updateStatus($id, $data);
			$msg = ['sukses' => 'Aktivasi akun user telah dilakukan.'];
			echo json_encode($msg);
		} else {
			exit('Request Error');
		}
	}

	public function deactive()
	{
		if ($this->request->isAJAX()) {
			$id = $this->request->getPost('id');
			$data = ['status_user' => 'deactive'];
			$this->m_pengguna->updateStatus($id, $data);
			$msg = ['sukses' => 'Akun user telah di non-aktifkan.'];
			echo json_encode($msg);
		} else {
			exit('Request Error');
		}
	}

	public function delete()
	{
		if ($this->request->isAJAX()) {
			$id = $this->request->getPost('id');
			$data = ['status_cd' => 'nullified'];
			$this->m_pengguna->updateStatus($id, $data);
			$msg = ['sukses' => 'Akun user telah di hapus.'];
			echo json_encode($msg);
		} else {
			exit('Request Error');
		}
	}
}
