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
        'lokasi'        => 'required|in_list[palembang,jambi,bengkulu,bangka_belitung]',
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
            'in_list'    => 'Pilih lokasi yang valid',
        ],
        'instruktur_id' => [
            'required' => 'Instruktur harus dipilih',
        ],
    ];
    
    protected $skipValidation       = false;

    // Get jadwal with instruktur name
    public function getJadwalWithInstruktur(?string $lokasi = null)
    {
        $builder = $this->select('jadwal.*, instruktur.nama_lengkap as nama_instruktur')
                    ->join('instruktur', 'instruktur.id = jadwal.instruktur_id');

        if ($lokasi !== null && $lokasi !== '') {
            $normalized = InstrukturModel::normalizeLokasi($lokasi);
            $builder->where(
                InstrukturModel::lokasiSql('jadwal.lokasi') . ' = ' . $this->db->escape($normalized),
                null,
                false
            );
        }

        return $builder->orderBy('jadwal.id', 'DESC')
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

    public function getJadwalByLokasiInstruktur(string $lokasi): array
    {
        $builder = $this->distinct()
            ->select('jadwal.*, instruktur.nama_lengkap as nama_instruktur')
            ->join('instruktur', 'instruktur.id = jadwal.instruktur_id', 'left')
            ->join('kelas_peserta', 'kelas_peserta.jadwal_id = jadwal.id', 'left')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id', 'left')
            ->where('jadwal.status', 'aktif');

        $this->applyLokasiFilter($builder, $lokasi, [
            'instruktur.lokasi_pelatihan',
            'jadwal.lokasi',
            'transaksi.lokasi_pelatihan',
        ]);

        return $builder->orderBy('jadwal.hari', 'ASC')
            ->orderBy('jadwal.jam_mulai', 'ASC')
            ->findAll();
    }

    public function getJadwalForLokasi($jadwalId, string $lokasi): ?array
    {
        $builder = $this->distinct()
            ->select('jadwal.*')
            ->join('instruktur', 'instruktur.id = jadwal.instruktur_id', 'left')
            ->join('kelas_peserta', 'kelas_peserta.jadwal_id = jadwal.id', 'left')
            ->join('transaksi', 'transaksi.id = kelas_peserta.transaksi_id', 'left')
            ->where('jadwal.id', $jadwalId)
            ->where('jadwal.status', 'aktif');

        $this->applyLokasiFilter($builder, $lokasi, [
            'instruktur.lokasi_pelatihan',
            'jadwal.lokasi',
            'transaksi.lokasi_pelatihan',
        ]);

        return $builder->first();
    }

    private function applyLokasiFilter($builder, string $lokasi, array $columns): void
    {
        $normalized = InstrukturModel::normalizeLokasi($lokasi);
        $escaped = $this->db->escape($normalized);

        $builder->groupStart();
        foreach ($columns as $index => $column) {
            $condition = InstrukturModel::lokasiSql($column) . ' = ' . $escaped;

            if ($index === 0) {
                $builder->where($condition, null, false);
                continue;
            }

            $builder->orWhere($condition, null, false);
        }
        $builder->groupEnd();
    }
}
