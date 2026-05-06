<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Detail Transaksi' ?></title>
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
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
                            <li>
                                <a href="<?= base_url('peserta/dashboard') ?>" aria-expanded="true">
                                    <i class="ti-home"></i><span>Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('peserta/paket') ?>" aria-expanded="true">
                                    <i class="fa fa-shopping-cart"></i><span>Pilih Paket</span>
                                </a>
                            </li>
                            <li class="active">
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
                            <li>
                                <h3><i class="ti-user"></i> <?= session()->get('peserta_nama') ?></h3>
                            </li>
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
                            <h4 class="page-title pull-left">Detail Transaksi</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><a href="<?= base_url('peserta/transaksi') ?>">Transaksi</a></li>
                                <li><span>Detail</span></li>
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
                <div class="row mt-5">
                    <div class="col-lg-8 offset-lg-2">
                        <!-- Status Alert -->
                        <?php
                        $alertClass = '';
                        $alertIcon = '';
                        $alertTitle = '';
                        $alertMessage = '';
                        
                        switch ($transaksi['status_pembayaran']) {
                            case 'belum_bayar':
                                $alertClass = 'alert-warning';
                                $alertIcon = 'fa-exclamation-circle';
                                $alertTitle = 'Belum Bayar';
                                $alertMessage = 'Silakan lakukan pembayaran dan upload bukti transfer.';
                                break;
                            case 'menunggu_verifikasi':
                                $alertClass = 'alert-info';
                                $alertIcon = 'fa-info-circle';
                                $alertTitle = 'Menunggu Verifikasi';
                                $alertMessage = 'Bukti pembayaran Anda sedang diverifikasi oleh admin.';
                                break;
                            case 'lunas':
                                $alertClass = 'alert-success';
                                $alertIcon = 'fa-check-circle';
                                $alertTitle = 'Lunas';
                                $alertMessage = 'Pembayaran Anda telah diverifikasi. Selamat berlatih!';
                                break;
                            case 'ditolak':
                                $alertClass = 'alert-danger';
                                $alertIcon = 'fa-times-circle';
                                $alertTitle = 'Ditolak';
                                $alertMessage = 'Bukti pembayaran Anda ditolak. Silakan upload ulang dengan bukti yang benar.';
                                break;
                            default:
                                $alertClass = 'alert-secondary';
                                $alertIcon = 'fa-info';
                                $alertTitle = 'Status';
                                $alertMessage = ucfirst(str_replace('_', ' ', $transaksi['status_pembayaran']));
                        }
                        ?>
                        
                        <div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
                            <i class="fa <?= $alertIcon ?>"></i> <strong><?= $alertTitle ?>:</strong> <?= $alertMessage ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <!-- Card Detail Transaksi -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mb-4">
                                    <i class="ti-receipt"></i> Informasi Transaksi
                                </h4>
                                
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="35%">Kode Transaksi</th>
                                        <td><strong><?= esc($transaksi['kode_transaksi']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Transaksi</th>
                                        <td><?= date('d F Y, H:i', strtotime($transaksi['tanggal_transaksi'])) ?> WIB</td>
                                    </tr>
                                    <tr>
                                        <th>Nama Paket</th>
                                        <td><?= esc($transaksi['nama_paket']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Durasi Paket</th>
                                        <td><?= esc($transaksi['durasi_bulan']) ?> Bulan</td>
                                    </tr>
                                    <tr>
                                        <th>Lokasi Pelatihan</th>
                                        <td><?= esc($transaksi['lokasi_pelatihan']) ?></td>
                                    </tr>
                                    <?php if (!empty($transaksi['tanggal_mulai'])): ?>
                                    <tr>
                                        <th>Periode Pelatihan</th>
                                        <td>
                                            <?= date('d F Y', strtotime($transaksi['tanggal_mulai'])) ?>
                                            s/d
                                            <?= date('d F Y', strtotime($transaksi['tanggal_selesai'])) ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <th>Total Bayar</th>
                                        <td><strong class="text-primary" style="font-size: 18px;">Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.') ?></strong></td>
                                    </tr>
                                </table>

                                <hr class="my-4">

                                <h5 class="mb-3"><i class="fa fa-credit-card"></i> Informasi Pembayaran</h5>
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="35%">Status Pembayaran</th>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            $statusText = '';
                                            switch ($transaksi['status_pembayaran']) {
                                                case 'belum_bayar':
                                                    $statusClass = 'badge-warning';
                                                    $statusText = 'Belum Bayar';
                                                    break;
                                                case 'menunggu_verifikasi':
                                                    $statusClass = 'badge-info';
                                                    $statusText = 'Menunggu Verifikasi';
                                                    break;
                                                case 'lunas':
                                                    $statusClass = 'badge-success';
                                                    $statusText = 'Lunas';
                                                    break;
                                                case 'ditolak':
                                                    $statusClass = 'badge-danger';
                                                    $statusText = 'Ditolak';
                                                    break;
                                                default:
                                                    $statusClass = 'badge-secondary';
                                                    $statusText = ucfirst(str_replace('_', ' ', $transaksi['status_pembayaran']));
                                            }
                                            ?>
                                            <span class="badge <?= $statusClass ?> p-2"><?= $statusText ?></span>
                                        </td>
                                    </tr>
                                    <?php if (!empty($transaksi['metode_pembayaran'])): ?>
                                    <tr>
                                        <th>Metode Pembayaran</th>
                                        <td><?= esc($transaksi['metode_pembayaran']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($transaksi['tanggal_upload_bukti'])): ?>
                                    <tr>
                                        <th>Tanggal Upload Bukti</th>
                                        <td><?= date('d F Y, H:i', strtotime($transaksi['tanggal_upload_bukti'])) ?> WIB</td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($transaksi['bukti_pembayaran'])): ?>
                                    <tr>
                                        <th>Bukti Pembayaran</th>
                                        <td>
                                            <a href="<?= base_url('uploads/bukti_pembayaran/' . $transaksi['bukti_pembayaran']) ?>" target="_blank" class="btn btn-sm btn-info">
                                                <i class="fa fa-eye"></i> Lihat Bukti
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($transaksi['catatan_admin'])): ?>
                                    <tr>
                                        <th>Catatan Admin</th>
                                        <td>
                                            <div class="alert alert-<?= $transaksi['status_pembayaran'] == 'ditolak' ? 'danger' : 'info' ?> mb-0">
                                                <?= esc($transaksi['catatan_admin']) ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </table>

                                <!-- Action Buttons -->
                                <div class="mt-4">
                                    <?php if ($transaksi['status_pembayaran'] == 'belum_bayar' || $transaksi['status_pembayaran'] == 'ditolak'): ?>
                                        <a href="<?= base_url('peserta/transaksi/bayar/' . $transaksi['id']) ?>" class="btn btn-primary">
                                            <i class="fa fa-credit-card"></i> Bayar Sekarang
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= base_url('peserta/transaksi') ?>" class="btn btn-secondary">
                                        <i class="fa fa-arrow-left"></i> Kembali ke Daftar Transaksi
                                    </a>

                                    <?php if ($transaksi['status_pembayaran'] == 'lunas'): ?>
                                        <button onclick="window.print()" class="btn btn-success">
                                            <i class="fa fa-print"></i> Cetak
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- main content area end -->

        <!-- footer area start-->
        <footer>
            <div class="footer-area">
                <p>© <?= date('Y') ?> Aplikasi Pendaftaran Pendidikan Jasmani. All rights reserved.</p>
            </div>
        </footer>
        <!-- footer area end-->
    </div>

    <!-- jquery latest version -->
    <script src="<?= base_url(); ?>assets-admin/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="<?= base_url(); ?>assets-admin/js/popper.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/bootstrap.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/owl.carousel.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/metisMenu.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/jquery.slimscroll.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/jquery.slicknav.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- others plugins -->
    <script src="<?= base_url(); ?>assets-admin/js/plugins.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/scripts.js"></script>

    <style>
        @media print {
            .sidebar-menu, .header-area, .page-title-area, footer, .btn {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
</body>

</html>
