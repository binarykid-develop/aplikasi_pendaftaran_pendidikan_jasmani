<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Daftar Kelas untuk Absensi</h4>
                    <p class="text-muted mb-4">Pilih kelas untuk melakukan absensi harian</p>
                    <?php if (!empty($lokasi_instruktur)): ?>
                        <div class="mb-3">
                            <span class="badge badge-danger">Lokasi: <?= esc($lokasi_instruktur) ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <?php if (!empty($jadwal_list)): ?>
                            <?php foreach ($jadwal_list as $jadwal): ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="mb-0"><?= esc($jadwal['hari']) ?></h5>
                                        </div>
                                        <div class="card-body">
                                            <p class="mb-2"><strong><i class="ti-time"></i> Waktu:</strong> <?= esc($jadwal['jam_mulai']) ?> - <?= esc($jadwal['jam_selesai']) ?></p>
                                            <p class="mb-2"><strong><i class="ti-location-pin"></i> Lokasi:</strong> <?= esc($jadwal['lokasi']) ?></p>
                                            <p class="mb-2"><strong><i class="ti-info-alt"></i> Status:</strong> 
                                                <span class="badge badge-<?= $jadwal['status'] == 'aktif' ? 'success' : 'danger' ?>">
                                                    <?= ucfirst($jadwal['status']) ?>
                                                </span>
                                            </p>
                                            <?php if (!empty($jadwal['keterangan'])): ?>
                                                <p class="mb-2 text-muted"><small><?= esc($jadwal['keterangan']) ?></small></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-footer">
                                            <a href="<?= base_url('instruktur/absensi/input/' . $jadwal['id']) ?>" class="btn btn-primary btn-sm btn-block">
                                                <i class="ti-check"></i> Input Absensi Hari Ini
                                            </a>
                                            <a href="<?= base_url('instruktur/absensi/rekap/' . $jadwal['id']) ?>" class="btn btn-info btn-sm btn-block mt-2">
                                                <i class="ti-bar-chart"></i> Lihat Rekap Absensi
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="ti-info"></i> Tidak ada jadwal yang tersedia saat ini.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Additional scripts if needed
</script>
<?= $this->endSection() ?>
