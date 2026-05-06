<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Dashboard Peserta' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets-front/images/logo-puslatjas.png') ?>">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/metisMenu.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/slicknav.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/typography.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/default-css.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/styles.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/responsive.css">
    <script src="<?= base_url(); ?>assets-admin/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <div class="page-container">
        <!-- sidebar menu area start -->
        <div class="sidebar-menu">
            <div class="sidebar-header">
                <div class="logo">
                    <a href="<?= base_url('peserta/dashboard') ?>">
                        <img src="<?= base_url('assets-front/images/logo-puslatjas.png') ?>" alt="Logo Puslat Jas" style="height: 40px; width: auto;">
                    </a>
                </div>
            </div>
            <div class="main-menu">
                <div class="menu-inner">
                    <nav>
                        <ul class="metismenu" id="menu">
                            <li class="active">
                                <a href="<?= base_url('peserta/dashboard') ?>" aria-expanded="true">
                                    <i class="ti-home"></i><span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('peserta/paket') ?>" aria-expanded="true">
                                    <i class="fa fa-shopping-cart"></i><span>Pilih Paket</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('peserta/transaksi') ?>" aria-expanded="true">
                                    <i class="ti-receipt"></i><span>Transaksi Saya</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('peserta/profil') ?>" aria-expanded="true">
                                    <i class="ti-user"></i><span>Profil Saya</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('peserta/logout') ?>" aria-expanded="true">
                                    <i class="ti-power-off"></i><span>Keluar</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!-- sidebar menu area end -->

        <!-- main content area start -->
        <div class="main-content">
            <!-- header area start -->
            <div class="header-area">
                <div class="row align-items-center">
                    <div class="col-md-6 col-sm-8 clearfix">
                        <div class="nav-btn pull-left">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-4 clearfix">
                        <ul class="notification-area pull-right">
                            <li id="full-view"><i class="ti-fullscreen"></i></li>
                            <li id="full-view-exit"><i class="ti-zoom-out"></i></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- header area end -->

            <!-- page title area start -->
            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                            <h4 class="page-title pull-left">Dashboard Peserta</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><span>Dashboard</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 clearfix">
                        <div class="user-profile pull-right">
                            <img class="avatar user-thumb" src="<?= base_url(); ?>assets-admin/images/author/avatar.png" alt="avatar">
                            <h4 class="user-name dropdown-toggle" data-toggle="dropdown">
                                <?= session()->get('peserta_nama') ?> <i class="fa fa-angle-down"></i>
                            </h4>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?= base_url('peserta/profil') ?>">Profil</a>
                                <a class="dropdown-item" href="<?= base_url('peserta/logout') ?>">Keluar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- page title area end -->

            <div class="main-content-inner">
                <!-- Informasi Selamat Datang -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h3>Selamat Datang, <?= esc($peserta['nama_lengkap']) ?>!</h3>
                                <p class="text-muted">Ini adalah dashboard Anda untuk mengelola pelatihan fisik jasmani.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistik Cards -->
                <div class="row mt-4">
                    <!-- Total Transaksi -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary text-white rounded-circle p-3">
                                            <i class="ti-receipt fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                                        <h6 class="mb-1 text-muted">Total Transaksi</h6>
                                        <h2 class="mb-0"><?= $total_transaksi ?></h2>
                                        <small class="text-muted">Semua Transaksi</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transaksi Lunas -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success text-white rounded-circle p-3">
                                            <i class="fa fa-check-circle fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                                        <h6 class="mb-1 text-muted">Transaksi Lunas</h6>
                                        <h2 class="mb-0"><?= $transaksi_lunas ?></h2>
                                        <small class="text-muted">Pembayaran Selesai</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transaksi Pending -->
                    <div class="col-xl-4 col-md-6">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-warning text-white rounded-circle p-3">
                                            <i class="fa fa-clock-o fa-2x"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3" style="margin-left: 15px;">
                                        <h6 class="mb-1 text-muted">Transaksi Pending</h6>
                                        <h2 class="mb-0"><?= $transaksi_pending ?></h2>
                                        <small class="text-muted">Belum Dibayar</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paket Aktif -->
                <?php if ($transaksi_aktif): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Paket Pelatihan Aktif</h4>
                                <div class="alert alert-success mt-3">
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 class="header-title">Belum Ada Paket Aktif</h4>
                                <p class="text-muted mt-3">Anda belum memiliki paket pelatihan aktif. Silakan pilih paket yang sesuai.</p>
                                <a href="<?= base_url('peserta/paket') ?>" class="btn btn-primary mt-3">
                                    <i class="fa fa-shopping-cart"></i> Pilih Paket Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Riwayat Transaksi Terbaru -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="header-title">Riwayat Transaksi</h4>
                                    <a href="<?= base_url('peserta/transaksi') ?>" class="btn btn-sm btn-primary">
                                        Lihat Semua
                                    </a>
                                </div>
                                <div class="single-table">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="text-uppercase bg-light">
                                                <tr>
                                                    <th>Kode Transaksi</th>
                                                    <th>Paket</th>
                                                    <th>Total Bayar</th>
                                                    <th>Tanggal</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($transaksi)): ?>
                                                    <?php foreach (array_slice($transaksi, 0, 5) as $t): ?>
                                                    <tr>
                                                        <td><?= esc($t['kode_transaksi']) ?></td>
                                                        <td><?= esc($t['nama_paket']) ?></td>
                                                        <td>Rp <?= number_format($t['total_bayar'], 0, ',', '.') ?></td>
                                                        <td><?= date('d/m/Y', strtotime($t['tanggal_transaksi'])) ?></td>
                                                        <td>
                                                            <?php if ($t['status_pembayaran'] == 'pending'): ?>
                                                                <span class="badge badge-info">Pending</span>
                                                            <?php elseif ($t['status_pembayaran'] == 'menunggu_verifikasi'): ?>
                                                                <span class="badge badge-warning">Menunggu Verifikasi</span>
                                                            <?php elseif ($t['status_pembayaran'] == 'lunas'): ?>
                                                                <span class="badge badge-success">Lunas</span>
                                                            <?php else: ?>
                                                                <span class="badge badge-danger">Ditolak</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?= base_url('peserta/transaksi/detail/' . $t['id']) ?>" class="btn btn-sm btn-info">
                                                                <i class="ti-eye"></i> Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="6" class="text-center">Belum ada transaksi</td>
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
        </div>
        <!-- main content area end -->

        <!-- footer area start -->
        <footer>
            <div class="footer-area">
                <p>&copy; <?= date('Y') ?> Sistem Kursus Pelatihan Fisik Jasmani</p>
            </div>
        </footer>
        <!-- footer area end -->
    </div>

    <!-- jquery latest version -->
    <script src="<?= base_url(); ?>assets-admin/js/vendor/jquery-2.2.4.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/popper.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/bootstrap.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/owl.carousel.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/metisMenu.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/jquery.slimscroll.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/jquery.slicknav.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/plugins.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/scripts.js"></script>
</body>

</html>
