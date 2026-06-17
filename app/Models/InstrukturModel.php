<?php

namespace App\Models;

use CodeIgniter\Model;

class InstrukturModel extends Model
{
    protected $table            = 'instruktur';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_lengkap',
        'email',
        'username',
        'password',
        'no_telepon',
        'spesialisasi',
        'lokasi_pelatihan',
        'pengalaman',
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
        'nama_lengkap' => 'required|min_length[3]|max_length[255]',
        'email'        => 'required|valid_email',
        'no_telepon'   => 'required|min_length[10]|max_length[20]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            // Cek apakah password sudah di-hash (bcrypt hash selalu dimulai dengan $2y$)
            if (!str_starts_with($data['data']['password'], '$2y$')) {
                $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
            }
        }
        return $data;
    }

    public static function normalizeLokasi(?string $lokasi): string
    {
        $lokasi = strtolower(trim((string) $lokasi));
        $lokasi = str_replace([' ', '-'], '_', $lokasi);
        $lokasi = preg_replace('/[^a-z0-9_]/', '', $lokasi) ?? '';
        $lokasi = preg_replace('/_+/', '_', $lokasi) ?? '';

        return trim($lokasi, '_');
    }

    public static function lokasiSql(string $column): string
    {
        return "LOWER(REPLACE(REPLACE({$column}, ' ', '_'), '-', '_'))";
    }

    private function whereLokasi(string $lokasi): self
    {
        $normalized = self::normalizeLokasi($lokasi);

        return $this->where(
            self::lokasiSql('lokasi_pelatihan') . ' = ' . $this->db->escape($normalized),
            null,
            false
        );
    }

    public function getLokasiById($instrukturId): ?string
    {
        $instruktur = $this->select('lokasi_pelatihan')->find($instrukturId);
        $lokasi = self::normalizeLokasi($instruktur['lokasi_pelatihan'] ?? '');

        return $lokasi !== '' ? $lokasi : null;
    }

    public function getInstrukturAktif()
    {
        return $this->where('status', 'aktif')
                    ->orderBy('nama_lengkap', 'ASC')
                    ->findAll();
    }

    /**
     * Get instruktur berdasarkan lokasi
     */
    public function getInstrukturByLokasi($lokasi)
    {
        return $this->whereLokasi($lokasi)
                    ->where('status', 'aktif')
                    ->orderBy('nama_lengkap', 'ASC')
                    ->findAll();
    }

    /**
     * Get head coach berdasarkan lokasi
     */
    public function getHeadCoachByLokasi($lokasi)
    {
        return $this->whereLokasi($lokasi)
                    ->where('status', 'aktif')
                    ->groupStart()
                        ->like('username', 'head_coach')
                        ->orLike('spesialisasi', 'Head Coach')
                    ->groupEnd()
                    ->orderBy('created_at', 'ASC')
                    ->first();
    }

    /**
     * Get instruktur ID by lokasi (untuk auto-assign)
     */
    public function getInstrukturIdByLokasi($lokasi)
    {
        $headCoach = $this->getHeadCoachByLokasi($lokasi);
        
        if ($headCoach) {
            return $headCoach['id'];
        }
        
        // Jika tidak ada head coach, ambil instruktur pertama yang aktif
        $instruktur = $this->whereLokasi($lokasi)
                          ->where('status', 'aktif')
                          ->orderBy('created_at', 'ASC')
                          ->first();
        
        return $instruktur ? $instruktur['id'] : null;
    }
}
