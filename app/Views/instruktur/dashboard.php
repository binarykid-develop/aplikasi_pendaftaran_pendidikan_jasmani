<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">
    <!-- Welcome Section -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-2">Selamat Datang, <?= session()->get('nama_instruktur') ?? 'Instruktur' ?>!</h3>
                            <p class="text-muted mb-0">Portal Instruktur - Pelatihan Pendidikan Jasmani</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <i class="ti-user" style="font-size: 60px; color: #007bff;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-3">
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="seo-fact sbg1">
                    <a href="<?= base_url('instruktur/absensi') ?>">
                        <div class="p-4 d-flex justify-content-between align-items-center">
                            <div class="seofct-icon"><i class="ti-check-box"></i> Absensi Harian</div>
                            <h2><?= count($jadwal_list ?? []) ?></h2>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="seo-fact sbg2">
                    <a href="<?= base_url('instruktur/penilaian') ?>">
                        <div class="p-4 d-flex justify-content-between align-items-center">
                            <div class="seofct-icon"><i class="ti-clipboard"></i> Penilaian</div>
                            <h2><?= count($jadwal_list ?? []) ?></h2>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="seo-fact sbg3">
                    <div class="p-4 d-flex justify-content-between align-items-center">
                        <div class="seofct-icon"><i class="ti-user"></i> Peserta Aktif</div>
                        <h2><?= $total_peserta_aktif ?? 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="seo-fact sbg4">
                    <div class="p-4 d-flex justify-content-between align-items-center">
                        <div class="seofct-icon"><i class="ti-alert"></i> Paket Expired</div>
                        <h2><?= $total_peserta_expired ?? 0 ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peserta dengan Paket Expired -->
    <?php if (!empty($peserta_expired)): ?>
    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="ti-alert"></i> Peserta dengan Paket Habis Masa Berlaku</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peserta</th>
                                    <th>Email</th>
                                    <th>Paket</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($peserta_expired as $index => $peserta): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= esc($peserta['nama_peserta']) ?></td>
                                        <td><?= esc($peserta['email']) ?></td>
                                        <td><?= esc($peserta['nama_paket']) ?></td>
                                        <td><?= date('d M Y', strtotime($peserta['tanggal_selesai'])) ?></td>
                                        <td>
                                            <span class="badge badge-danger">
                                                Expired (<?= abs($peserta['sisa_hari']) ?> hari lalu)
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="ti-info-alt"></i> Peserta dengan paket expired tidak dapat mengakses fitur pelatihan. 
                        Mereka perlu memperpanjang paket melalui sistem.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Daftar Kelas -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mb-4">Daftar Kelas Saya</h4>
                    
                    <?php if (!empty($jadwal_list)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($jadwal_list as $index => $jadwal): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><strong><?= esc($jadwal['hari']) ?></strong></td>
                                            <td><?= esc($jadwal['jam_mulai']) ?> - <?= esc($jadwal['jam_selesai']) ?></td>
                                            <td><?= esc($jadwal['lokasi']) ?></td>
                                            <td>
                                                <span class="badge badge-<?= $jadwal['status'] == 'aktif' ? 'success' : 'danger' ?>">
                                                    <?= ucfirst($jadwal['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('instruktur/absensi/input/' . $jadwal['id']) ?>" 
                                                   class="btn btn-sm btn-primary" title="Absensi">
                                                    <i class="ti-check"></i>
                                                </a>
                                                <a href="<?= base_url('instruktur/penilaian/pilih-periode/' . $jadwal['id']) ?>" 
                                                   class="btn btn-sm btn-success" title="Penilaian">
                                                    <i class="ti-pencil-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="ti-info"></i> Belum ada jadwal kelas yang ditugaskan kepada Anda.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi -->
    <div class="row mt-3 mb-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="ti-info-alt"></i> Panduan Singkat</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="ti-check text-success"></i> <strong>Absensi Harian:</strong> Input kehadiran peserta setiap hari</li>
                        <li class="mb-2"><i class="ti-check text-success"></i> <strong>Penilaian Bulanan:</strong> Nilai peserta setiap bulan</li>
                        <li class="mb-2"><i class="ti-check text-success"></i> <strong>Lampiran:</strong> Dapat menambah file lampiran</li>
                        <li class="mb-2"><i class="ti-check text-success"></i> <strong>Modul:</strong> Upload modul penilaian bulanan</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="ti-alert"></i> Pengingat</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="ti-alert text-warning"></i> Lakukan absensi tepat waktu</li>
                        <li class="mb-2"><i class="ti-alert text-warning"></i> Penilaian bulanan harus final sebelum akhir bulan</li>
                        <li class="mb-2"><i class="ti-alert text-warning"></i> Pastikan data sudah benar sebelum disimpan</li>
                        <li class="mb-2"><i class="ti-alert text-warning"></i> Hubungi admin jika ada kendala</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
