<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table            = 'pendaftaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_lengkap',
        'email',
        'no_telepon',
        'no_telepon_wali_murid',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'catatan_riwayat_penyakit',
        'lokasi',
        'foto',
        'status_verifikasi',
        'catatan_admin'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'nama_lengkap'  => 'required|min_length[3]|max_length[255]',
        'email'         => 'required|valid_email|is_unique[pendaftaran.email]',
        'no_telepon'    => 'required|min_length[10]|max_length[20]',
        'no_telepon_wali_murid' => 'permit_empty|min_length[10]|max_length[20]',
        'tanggal_lahir' => 'required|valid_date',
        'jenis_kelamin' => 'required|in_list[L,P]',
        'alamat'        => 'required',
        'catatan_riwayat_penyakit' => 'permit_empty|max_length[1000]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getPendaftaranByStatus($status)
    {
        return $this->where('status_verifikasi', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function countByStatus($status)
    {
        return $this->where('status_verifikasi', $status)->countAllResults();
    }

    public function updateStatus($id, $status, $catatan = null)
    {
        $data = [
            'status_verifikasi' => $status,
        ];
        
        if ($catatan !== null) {
            $data['catatan_admin'] = $catatan;
        }
        
        return $this->update($id, $data);
    }
}
