<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Pembayaran' ?></title>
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
                            <h4 class="page-title pull-left">Pembayaran</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><a href="<?= base_url('peserta/transaksi') ?>">Transaksi</a></li>
                                <li><span>Pembayaran</span></li>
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
                <!-- Alert Messages -->
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                        <strong>Error!</strong>
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="row mt-5">
                    <!-- Detail Transaksi -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mb-4">Detail Transaksi</h4>
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="40%">Kode Transaksi</th>
                                        <td><strong><?= esc($transaksi['kode_transaksi']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Paket</th>
                                        <td><?= esc($transaksi['nama_paket']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Durasi</th>
                                        <td><?= esc($transaksi['durasi_bulan']) ?> Bulan</td>
                                    </tr>
                                    <tr>
                                        <th>Lokasi Pelatihan</th>
                                        <td><?= esc($transaksi['lokasi_pelatihan']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Total Bayar</th>
                                        <td><strong class="text-primary">Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.') ?></strong></td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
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
                                            <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Informasi Rekening -->
                        <div class="card mt-4">
                            <div class="card-body">
                                <h4 class="header-title mb-3">Informasi Rekening</h4>
                                <div class="alert alert-info">
                                    <p><strong>Silakan transfer ke rekening berikut:</strong></p>
                                    <hr>
                                    <p class="mb-1"><strong>Bank BCA</strong></p>
                                    <p class="mb-1">No. Rekening: <strong>1234567890</strong></p>
                                    <p class="mb-1">Atas Nama: <strong>Pusat Pelatihan Jasmani</strong></p>
                                    <hr>
                                    <p class="mb-1"><strong>Bank Mandiri</strong></p>
                                    <p class="mb-1">No. Rekening: <strong>0987654321</strong></p>
                                    <p class="mb-0">Atas Nama: <strong>Pusat Pelatihan Jasmani</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Upload Bukti Pembayaran -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mb-4">Upload Bukti Pembayaran</h4>
                                
                                <?php if ($transaksi['status_pembayaran'] == 'ditolak' && !empty($transaksi['catatan_admin'])): ?>
                                    <div class="alert alert-warning">
                                        <strong>Catatan Admin:</strong><br>
                                        <?= esc($transaksi['catatan_admin']) ?>
                                    </div>
                                <?php endif; ?>

                                <form action="<?= base_url('peserta/transaksi/uploadBukti/' . $transaksi['id']) ?>" method="post" enctype="multipart/form-data" id="formUpload">
                                    <?= csrf_field() ?>
                                    
                                    <div class="form-group">
                                        <label for="metode_pembayaran">Metode Pembayaran <span class="text-danger">*</span></label>
                                        <select class="form-control" id="metode_pembayaran" name="metode_pembayaran" required>
                                            <option value="">-- Pilih Metode Pembayaran --</option>
                                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                            <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                                            <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="bukti_pembayaran">Bukti Pembayaran <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/*" required>
                                        <small class="form-text text-muted">
                                            Format: JPG, JPEG, PNG. Maksimal 2MB.
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <div id="preview" class="mt-2" style="display: none;">
                                            <img id="preview-image" src="" alt="Preview" class="img-fluid img-thumbnail" style="max-height: 300px;">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fa fa-upload"></i> Upload Bukti Pembayaran
                                        </button>
                                        <a href="<?= base_url('peserta/transaksi') ?>" class="btn btn-secondary btn-block mt-2">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </form>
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

    <script>
        $(document).ready(function() {
            // Preview image before upload
            $('#bukti_pembayaran').on('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#preview-image').attr('src', e.target.result);
                        $('#preview').show();
                    }
                    reader.readAsDataURL(file);
                } else {
                    $('#preview').hide();
                }
            });

            // Form validation
            $('#formUpload').on('submit', function(e) {
                const fileInput = $('#bukti_pembayaran')[0];
                const metode = $('#metode_pembayaran').val();

                if (!metode) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih metode pembayaran',
                        confirmButtonColor: '#3085d6'
                    });
                    return false;
                }

                if (!fileInput.files.length) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih file bukti pembayaran',
                        confirmButtonColor: '#3085d6'
                    });
                    return false;
                }

                const file = fileInput.files[0];
                const fileSize = file.size / 1024 / 1024; // in MB

                if (fileSize > 2) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ukuran file terlalu besar. Maksimal 2MB',
                        confirmButtonColor: '#d33'
                    });
                    return false;
                }

                // Show loading
                Swal.fire({
                    title: 'Mengupload...',
                    text: 'Mohon tunggu',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            });
        });
    </script>
</body>

</html>
