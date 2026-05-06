<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['id', 'nama', 'jenis_kelamin', 'email', 'username', 'password', 'level', 'lokasi', 'status_user', 'alamat', 'telepon', 'foto_profil', 'created_dttm'];

    public function getPengguna()
    {
        $query = $this->db->table('users');
        $query->select('*');
        $query->where('status_cd', 'normal');
        $query->orderBy('id', 'DESC');
        $return = $query->get();
        return $return->getResult();
    }
    public function insertData($data)
    {
        $cek = $this->cekUsername($data['username']);
        if (count($cek) > 0) {
            return false; // kode jurusan sudah ada
        }
        $query = $this->db->table('users');
        return $query->insert($data); // true jika berhasil, false jika gagal
    }
    public function cekUsername($username)
    {
        return $this->db->table('users')
            ->where('username', $username)
            ->where('status_cd', 'normal')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResult();
    }
    public function get_by_id($id)
    {
        return $this->db->table('users')
            ->select('*')
            ->where('id', $id)
            ->get()
            ->getRowArray(); // ✅ langsung mengembalikan array, bukan stdClass
    }
    public function getAdminByLokasi($lokasi)
    {
        return $this->db->table('users')
            ->where('level', 'admin_cabang')
            ->where('lokasi', $lokasi)
            ->where('status_cd', 'normal')
            ->where('status_user', 'active')
            ->get()
            ->getRowArray();
    }

    public function updateData($id, $data)
    {
        $cek = $this->db->table('users')
            ->where('username', $data['username'])
            ->where('status_cd', 'normal')
            ->where('id !=', $id) // <<< abaikan record yang sedang diedit
            ->get()
            ->getResult();

        if (count($cek) > 0) {
            return false; // kode_jurusan sudah digunakan oleh record lain
        }

        // Update data
        return $this->db->table('users')
            ->where('id', $id)
            ->update($data);
    }
    public function updateStatus($id, $data)
    {
        $query = $this->db->table('users');
        $query->where('id', $id);
        $query->set($data);
        return $query->update();
    }
}
