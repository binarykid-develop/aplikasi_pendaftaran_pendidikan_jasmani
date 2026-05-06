<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['hari', 'jam_mulai', 'jam_selesai', 'lokasi', 'keterangan', 'instruktur_id', 'status'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'hari'          => 'required|in_list[Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu]',
        'jam_mulai'     => 'required',
        'jam_selesai'   => 'required',
        'lokasi'        => 'required|min_length[3]|max_length[255]',
        'instruktur_id' => 'required|integer',
        'status'        => 'required|in_list[aktif,non-aktif]',
    ];
    
    protected $validationMessages   = [
        'hari' => [
            'required'  => 'Hari harus diisi',
            'in_list'   => 'Pilih hari yang valid',
        ],
        'jam_mulai' => [
            'required'  => 'Jam mulai harus diisi',
        ],
        'jam_selesai' => [
            'required'  => 'Jam selesai harus diisi',
        ],
        'lokasi' => [
            'required'   => 'Lokasi harus diisi',
            'min_length' => 'Lokasi minimal 3 karakter',
        ],
        'instruktur_id' => [
            'required' => 'Instruktur harus dipilih',
        ],
    ];
    
    protected $skipValidation       = false;

    // Get jadwal with instruktur name
    public function getJadwalWithInstruktur()
    {
        return $this->select('jadwal.*, instruktur.nama_lengkap as nama_instruktur')
                    ->join('instruktur', 'instruktur.id = jadwal.instruktur_id')
                    ->orderBy('jadwal.id', 'DESC')
                    ->findAll();
    }

    // Get jadwal by instruktur ID
    public function getJadwalByInstruktur($instrukturId)
    {
        return $this->where('instruktur_id', $instrukturId)
                    ->where('status', 'aktif')
                    ->orderBy('hari', 'ASC')
                    ->findAll();
    }
}
