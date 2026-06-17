<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('styles') ?>
<style>
    .summary-box {
        border: 1px solid #e5e7eb;
        border-left: 4px solid #b20000;
        border-radius: 6px;
        padding: 16px;
        background: #fff;
        height: 100%;
    }
    .summary-box small {
        color: #6b7280;
        display: block;
        margin-bottom: 4px;
    }
    .summary-box strong {
        font-size: 24px;
        color: #111827;
    }
    .table td,
    .table th {
        vertical-align: middle;
    }
    .progress {
        height: 8px;
        border-radius: 8px;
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

    $bulanAktif = (int) ($bulan ?? date('n'));
    $tahunAktif = (int) ($tahun ?? date('Y'));
    $totalPeserta = count($rekap_data ?? []);
    $totalCatatan = 0;
    $totalHadir = 0;

    foreach ($rekap_data ?? [] as $row) {
        $totalCatatan += (int) ($row['statistik']['total'] ?? 0);
        $totalHadir += (int) ($row['statistik']['hadir'] ?? 0);
    }

    $persentaseKelas = $totalCatatan > 0 ? round(($totalHadir / $totalCatatan) * 100, 2) : 0;
?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="header-title mb-0">Rekap Absensi Kelas</h4>
                            <small class="text-muted">
                                <?= esc($jadwal['hari'] ?? '-') ?> |
                                <?= esc($jadwal['jam_mulai'] ?? '-') ?> - <?= esc($jadwal['jam_selesai'] ?? '-') ?> |
                                <?= esc($jadwal['lokasi'] ?? '-') ?>
                            </small>
                        </div>
                        <div class="col-md-5 text-right">
                            <a href="<?= base_url('instruktur/absensi') ?>" class="btn btn-secondary btn-sm">
                                <i class="ti-arrow-left"></i> Kembali
                            </a>
                            <a href="<?= base_url('instruktur/absensi/input/' . $jadwal_id) ?>" class="btn btn-primary btn-sm">
                                <i class="ti-check-box"></i> Input Absensi
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="get" action="<?= base_url('instruktur/absensi/rekap/' . $jadwal_id) ?>" class="mb-4">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <div class="form-group mb-md-0">
                                    <label for="bulan">Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control">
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
                                <a href="<?= base_url('instruktur/absensi/rekap/' . $jadwal_id) ?>" class="btn btn-light mt-3 mt-md-0">
                                    <i class="fa fa-refresh"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="summary-box">
                                <small>Total Peserta</small>
                                <strong><?= esc($totalPeserta) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="summary-box">
                                <small>Total Catatan Absensi</small>
                                <strong><?= esc($totalCatatan) ?></strong>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="summary-box">
                                <small>Persentase Hadir Kelas</small>
                                <strong><?= esc($persentaseKelas) ?>%</strong>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Peserta</th>
                                    <th width="10%">Hadir</th>
                                    <th width="10%">Izin</th>
                                    <th width="10%">Sakit</th>
                                    <th width="10%">Alpha</th>
                                    <th width="14%">Total</th>
                                    <th width="16%">Persentase</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($rekap_data)): ?>
                                    <?php foreach ($rekap_data as $index => $row): ?>
                                        <?php $statistik = $row['statistik'] ?? []; ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <strong><?= esc($row['nama_lengkap'] ?? '-') ?></strong><br>
                                                <small class="text-muted"><?= esc($row['email'] ?? '-') ?></small>
                                            </td>
                                            <td><span class="badge badge-success p-2"><?= esc($statistik['hadir'] ?? 0) ?></span></td>
                                            <td><span class="badge badge-info p-2"><?= esc($statistik['izin'] ?? 0) ?></span></td>
                                            <td><span class="badge badge-warning p-2"><?= esc($statistik['sakit'] ?? 0) ?></span></td>
                                            <td><span class="badge badge-danger p-2"><?= esc($statistik['alpha'] ?? 0) ?></span></td>
                                            <td><?= esc($statistik['total'] ?? 0) ?> catatan</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress flex-grow-1 mr-2">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= esc($statistik['persentase_hadir'] ?? 0) ?>%;"></div>
                                                    </div>
                                                    <strong><?= esc($statistik['persentase_hadir'] ?? 0) ?>%</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('instruktur/absensi/riwayat/' . $row['kelas_peserta_id']) ?>" class="btn btn-info btn-sm">
                                                    <i class="ti-clipboard"></i> Riwayat
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">Belum ada peserta untuk jadwal ini.</td>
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
