<?= $this->extend('admin/layout/main_layout'); ?>
<!-- MAIN CONTENT -->
<?= $this->section('content') ?>
<!-- Content Wrapper. Contains page content -->
<!-- page title area start -->
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Dashboard</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li><span>Dashboard</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            <div class="user-profile pull-right">
                <img class="avatar user-thumb" src="<?= base_url(); ?>assets-admin/images/author/avatar.png" alt="avatar">
                <h4 class="user-name dropdown-toggle" data-toggle="dropdown">Admin <i class="fa fa-angle-down"></i></h4>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="<?= base_url('admin/profil') ?>">Profil</a>
                    <a class="dropdown-item logout-link" href="#">Keluar</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- page title area end -->

<div class="main-content-inner">
    <!-- Statistik Cards -->
    <div class="row mt-5">
        <!-- Pendaftar Baru -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle p-3">
                                <i class="ti-clipboard fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                            <h6 class="mb-1 text-muted">Pendaftar Baru</h6>
                            <h2 class="mb-0"><?= $pendaftar_baru ?></h2>
                            <small class="text-muted">Menunggu Verifikasi</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="<?= base_url('admin/pendaftaran/baru') ?>" class="btn btn-sm btn-primary">
                        <i class="ti-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Peserta Aktif -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success text-white rounded-circle p-3">
                                <i class="ti-user fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                            <h6 class="mb-1 text-muted">Peserta Aktif</h6>
                            <h2 class="mb-0"><?= $total_peserta ?></h2>
                            <small class="text-muted">Total Peserta</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="<?= base_url('admin/peserta') ?>" class="btn btn-sm btn-success">
                        <i class="ti-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Transaksi Pending -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning text-white rounded-circle p-3">
                                <i class="ti-receipt fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                            <h6 class="mb-1 text-muted">Verifikasi Pembayaran</h6>
                            <h2 class="mb-0"><?= $transaksi_verifikasi ?></h2>
                            <small class="text-muted">Menunggu Verifikasi</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="<?= base_url('admin/transaksi/pending') ?>" class="btn btn-sm btn-warning">
                        <i class="ti-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info text-white rounded-circle p-3">
                                <i class="fa fa-money fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                            <h6 class="mb-1 text-muted">Total Pendapatan</h6>
                            <h2 class="mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h2>
                            <small class="text-muted">Transaksi Lunas</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="<?= base_url('admin/transaksi/lunas') ?>" class="btn btn-sm btn-info">
                        <i class="ti-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Pendaftaran -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Statistik Pendaftaran</h4>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Pendaftar</span>
                            <strong><?= $total_pendaftar ?></strong>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $total_pendaftar > 0 ? ($pendaftar_disetujui / $total_pendaftar * 100) : 0 ?>%">
                                Disetujui: <?= $pendaftar_disetujui ?>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Menunggu Verifikasi</span>
                            <strong><?= $pendaftar_baru ?></strong>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $total_pendaftar > 0 ? ($pendaftar_baru / $total_pendaftar * 100) : 0 ?>%">
                                Pending: <?= $pendaftar_baru ?>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Ditolak</span>
                            <strong><?= $pendaftar_ditolak ?></strong>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: <?= $total_pendaftar > 0 ? ($pendaftar_ditolak / $total_pendaftar * 100) : 0 ?>%">
                                Ditolak: <?= $pendaftar_ditolak ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Statistik Transaksi</h4>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Transaksi Lunas</span>
                            <strong><?= $transaksi_lunas ?></strong>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%">
                                Lunas: <?= $transaksi_lunas ?>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Menunggu Verifikasi</span>
                            <strong><?= $transaksi_verifikasi ?></strong>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 100%">
                                Verifikasi: <?= $transaksi_verifikasi ?>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Pending</span>
                            <strong><?= $transaksi_pending ?></strong>
                        </div>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 100%">
                                Pending: <?= $transaksi_pending ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendaftaran Terbaru -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Pendaftaran Terbaru</h4>
                    <div class="single-table mt-3">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="text-uppercase bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>No. Telepon</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($pendaftaran_terbaru)): ?>
                                        <?php $no = 1; foreach ($pendaftaran_terbaru as $p): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($p['nama_lengkap']) ?></td>
                                            <td><?= esc($p['email']) ?></td>
                                            <td><?= esc($p['no_telepon']) ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
                                            <td>
                                                <?php if ($p['status_verifikasi'] == 'pending'): ?>
                                                    <span class="badge badge-warning">Pending</span>
                                                <?php elseif ($p['status_verifikasi'] == 'disetujui'): ?>
                                                    <span class="badge badge-success">Disetujui</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Ditolak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/pendaftaran/detail/' . $p['id']) ?>" class="btn btn-sm btn-info">
                                                    <i class="ti-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada pendaftaran</td>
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
</div>
<?= $this->endSection() ?>