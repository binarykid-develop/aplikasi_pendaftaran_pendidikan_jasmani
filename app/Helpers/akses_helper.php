<?php

use App\Models\InstrukturModel;

/**
 * Helper kontrol akses admin berbasis level & lokasi.
 *
 * Level admin:
 *  - owner / admin_pusat : akses penuh semua lokasi & semua modul.
 *  - admin_cabang / user : terbatas pada lokasinya; transaksi & penilaian read-only.
 */

if (!function_exists('admin_level')) {
    function admin_level(): string
    {
        return (string) (session()->get('level') ?? '');
    }
}

if (!function_exists('admin_lokasi')) {
    /**
     * Lokasi admin yang sedang login (sudah dinormalisasi), atau null bila kosong.
     */
    function admin_lokasi(): ?string
    {
        $lokasi = InstrukturModel::normalizeLokasi((string) session()->get('lokasi'));

        return $lokasi !== '' ? $lokasi : null;
    }
}

if (!function_exists('is_lokasi_terbatas')) {
    /**
     * True bila level admin hanya boleh mengakses data sesuai lokasinya.
     */
    function is_lokasi_terbatas(): bool
    {
        return in_array(admin_level(), ['admin_cabang', 'user'], true);
    }
}

if (!function_exists('scope_lokasi')) {
    /**
     * Lokasi yang dipakai untuk memfilter data.
     * Mengembalikan null bila admin boleh melihat semua lokasi.
     */
    function scope_lokasi(): ?string
    {
        return is_lokasi_terbatas() ? admin_lokasi() : null;
    }
}

if (!function_exists('bisa_lihat_semua_lokasi')) {
    function bisa_lihat_semua_lokasi(): bool
    {
        return in_array(admin_level(), ['owner', 'admin_pusat'], true);
    }
}

if (!function_exists('bisa_kelola_transaksi')) {
    /**
     * Hanya owner & admin pusat yang boleh memverifikasi/menolak pembayaran.
     */
    function bisa_kelola_transaksi(): bool
    {
        return in_array(admin_level(), ['owner', 'admin_pusat'], true);
    }
}

if (!function_exists('bisa_kelola_penilaian')) {
    /**
     * Hanya owner & admin pusat yang boleh memfinalisasi penilaian.
     */
    function bisa_kelola_penilaian(): bool
    {
        return in_array(admin_level(), ['owner', 'admin_pusat'], true);
    }
}

if (!function_exists('bisa_kelola_admin')) {
    /**
     * Hanya owner & admin pusat yang boleh mengelola data admin (pengguna).
     */
    function bisa_kelola_admin(): bool
    {
        return in_array(admin_level(), ['owner', 'admin_pusat'], true);
    }
}

if (!function_exists('lokasi_diizinkan')) {
    /**
     * True bila admin boleh mengakses data dengan lokasi $value.
     * Admin yang melihat semua lokasi selalu true.
     */
    function lokasi_diizinkan(?string $value): bool
    {
        $scope = scope_lokasi();

        if ($scope === null) {
            return true;
        }

        return InstrukturModel::normalizeLokasi((string) $value) === $scope;
    }
}

if (!function_exists('apply_lokasi_scope')) {
    /**
     * Terapkan filter lokasi ke Model/Builder bila admin terbatas lokasi.
     * Perbandingan dinormalisasi agar konsisten lintas format penyimpanan.
     *
     * @param object $query  Instance Model atau BaseBuilder
     * @param string $column Nama kolom lokasi (mis. 'lokasi', 'transaksi.lokasi_pelatihan')
     */
    function apply_lokasi_scope($query, string $column)
    {
        $lokasi = scope_lokasi();

        if ($lokasi !== null) {
            $escaped = db_connect()->escape($lokasi);
            $query->where(InstrukturModel::lokasiSql($column) . ' = ' . $escaped, null, false);
        }

        return $query;
    }
}
