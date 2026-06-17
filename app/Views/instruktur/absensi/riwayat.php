<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('styles') ?>
<style>
    .profile-box,
    .summary-box {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: #fff;
        height: 100%;
    }
    .profile-box {
        border-left: 4px solid #b20000;
        padding: 18px;
    }
    .summary-box {
        padding: 16px;
    }
    .summary-box small {
        color: #6b7280;
        display: block;
        margin-bottom: 4px;
    }
    .summary-box strong {
        color: #111827;
        font-size: 24px;
    }
    .status-badge {
        min-width: 72px;
        padding: 7px 10px;
        text-transform: capitalize;
    }
    .table td,
    .table th {
        vertical-align: middle;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $bulanOptions = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $bulanAktif = $bulan !== null && $bulan !== '' ? (int) $bulan : null;
    $tahunAktif = $tahun !== null && $tahun !== '' ? (int) $tahun : null;
    $periodeLabel = $bulanAktif && $tahunAktif
        ? ($bulanOptions[$bulanAktif] ?? $bulanAktif) . ' ' . $tahunAktif
        : 'Semua periode';
?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="header-title mb-0">Riwayat Absensi Peserta</h4>
                            <small class="text-muted"><?= esc($periodeLabel) ?></small>
                        </div>
                        <div class="col-md-5 text-right">
                            <a href="<?= base_url('instruktur/absensi') ?>" class="btn btn-secondary btn-sm">
                                <i class="ti-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-lg-5 mb-3">
                            <div class="profile-box">
                                <h5 class="mb-3">Data Peserta</h5>
                                <p class="mb-1"><strong><?= esc($kelas_peserta['nama_peserta'] ?? '-') ?></strong></p>
                                <p class="mb-1"><?= esc($kelas_peserta['email'] ?? '-') ?></p>
                                <p class="mb-1"><?= esc($kelas_peserta['no_telepon'] ?? '-') ?></p>
                                <hr>
                                <p class="mb-1">Paket: <strong><?= esc($kelas_peserta['nama_paket'] ?? '-') ?></strong></p>
                                <p class="mb-1">Lokasi: <?= esc(($kelas_peserta['lokasi_pelatihan'] ?? '') ?: ($kelas_peserta['lokasi'] ?? '-')) ?></p>
                                <p class="mb-0">
                                    Jadwal: <?= esc($kelas_peserta['hari'] ?? '-') ?>,
                                    <?= esc($kelas_peserta['jam_mulai'] ?? '-') ?> - <?= esc($kelas_peserta['jam_selesai'] ?? '-') ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="summary-box">
                                        <small>Total</small>
                                        <strong><?= esc($statistik['total'] ?? 0) ?></strong>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="summary-box">
                                        <small>Hadir</small>
                                        <strong><?= esc($statistik['hadir'] ?? 0) ?></strong>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="summary-box">
                                        <small>Persentase</small>
                                        <strong><?= esc($statistik['persentase_hadir'] ?? 0) ?>%</strong>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="summary-box">
                                        <small>Izin</small>
                                        <strong><?= esc($statistik['izin'] ?? 0) ?></strong>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="summary-box">
                                        <small>Sakit</small>
                                        <strong><?= esc($statistik['sakit'] ?? 0) ?></strong>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="summary-box">
                                        <small>Alpha</small>
                                        <strong><?= esc($statistik['alpha'] ?? 0) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="get" action="<?= base_url('instruktur/absensi/riwayat/' . $kelas_peserta['id']) ?>" class="mb-4">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <div class="form-group mb-md-0">
                                    <label for="bulan">Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        <option value="">Semua Bulan</option>
                                        <?php foreach ($bulanOptions as $key => $label): ?>
                                            <option value="<?= $key ?>" <?= $bulanAktif === (int) $key ? 'selected' : '' ?>>
                                                <?= esc($label) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-md-0">
                                    <label for="tahun">Tahun</label>
                                    <select name="tahun" id="tahun" class="form-control">
                                        <option value="">Semua Tahun</option>
                                        <?php for ($year = (int) date('Y') + 1; $year >= (int) date('Y') - 5; $year--): ?>
                                            <option value="<?= $year ?>" <?= $tahunAktif === $year ? 'selected' : '' ?>>
                                                <?= esc($year) ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <button type="submit" class="btn btn-danger mt-3 mt-md-0">
                                    <i class="fa fa-filter"></i> Terapkan Filter
                                </button>
                                <a href="<?= base_url('instruktur/absensi/riwayat/' . $kelas_peserta['id']) ?>" class="btn btn-light mt-3 mt-md-0">
                                    <i class="fa fa-refresh"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="14%">Tanggal</th>
                                    <th width="12%">Waktu</th>
                                    <th width="14%">Status</th>
                                    <th>Keterangan</th>
                                    <th width="12%">Lampiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($riwayat_absensi)): ?>
                                    <?php foreach ($riwayat_absensi as $row): ?>
                                        <?php
                                            $status = $row['status_kehadiran'] ?? '-';
                                            $statusClass = [
                                                'hadir' => 'success',
                                                'izin' => 'info',
                                                'sakit' => 'warning',
                                                'alpha' => 'danger',
                                            ][$status] ?? 'secondary';
                                        ?>
                                        <tr>
                                            <td><?= !empty($row['tanggal_absensi']) ? date('d/m/Y', strtotime($row['tanggal_absensi'])) : '-' ?></td>
                                            <td><?= !empty($row['waktu_absensi']) ? esc(substr($row['waktu_absensi'], 0, 5)) : '-' ?></td>
                                            <td>
                                                <span class="badge badge-<?= esc($statusClass) ?> status-badge">
                                                    <?= esc($status) ?>
                                                </span>
                                            </td>
                                            <td><?= nl2br(esc($row['keterangan'] ?? '-')) ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($row['lampiran'])): ?>
                                                    <span class="badge badge-secondary p-2">Ada</span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat absensi pada periode ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
