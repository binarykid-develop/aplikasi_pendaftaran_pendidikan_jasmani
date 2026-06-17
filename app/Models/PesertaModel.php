<?php

namespace App\Models;

use CodeIgniter\Model;

class PesertaModel extends Model
{
    protected $table            = 'peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pendaftaran_id',
        'username',
        'password',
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
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'username'      => 'required|min_length[5]|max_length[100]|is_unique[peserta.username]',
        'password'      => 'required|min_length[6]',
        'email'         => 'required|valid_email|is_unique[peserta.email]',
        'nama_lengkap'  => 'required|min_length[3]|max_length[255]',
        'no_telepon'    => 'required|min_length[10]|max_length[20]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }

    public function getPesertaAktif()
    {
        return $this->where('status', 'aktif')
                    ->orderBy('nama_lengkap', 'ASC')
                    ->findAll();
    }

    public function getPesertaWithTransaksi($id)
    {
        return $this->select('peserta.*, transaksi.*')
                    ->join('transaksi', 'transaksi.peserta_id = peserta.id', 'left')
                    ->where('peserta.id', $id)
                    ->first();
    }

    public function authenticate($usernameOrEmail, $password)
    {
        // Cari berdasarkan username atau email
        $peserta = $this->groupStart()
                        ->where('username', $usernameOrEmail)
                        ->orWhere('email', $usernameOrEmail)
                        ->groupEnd()
                        ->where('status', 'aktif')
                        ->first();
        
        if ($peserta) {
            // Cek jika password sudah di-hash
            if (password_verify($password, $peserta['password'])) {
                return $peserta;
            }
            // Cek jika password masih plain text (untuk password default 123456)
            else if ($peserta['password'] === $password) {
                return $peserta;
            }
        }
        
        return false;
    }
}
