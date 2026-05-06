<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Pilih Paket' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets-front/images/logo-puslatjas.png') ?>">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/metisMenu.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/slicknav.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/typography.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/default-css.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/styles.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/responsive.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="<?= base_url(); ?>assets-admin/js/vendor/modernizr-2.8.3.min.js"></script>
    <style>
        .filter-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            margin-bottom: 20px;
        }
        .badge-info {
            font-size: 11px;
            padding: 3px 8px;
        }
    </style>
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
                                <a href="<?= base_url('peserta/dashboard') ?>">
                                    <i class="ti-home"></i><span>Dashboard</span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="<?= base_url('peserta/paket') ?>">
                                    <i class="fa fa-shopping-cart"></i><span>Pilih Paket</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('peserta/transaksi') ?>">
                                    <i class="ti-receipt"></i><span>Transaksi Saya</span>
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
                            <h4 class="page-title pull-left">Pilih Paket Pelatihan</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><span>Paket</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 clearfix">
                        <div class="user-profile pull-right">
                            <img class="avatar user-thumb" src="<?= base_url(); ?>assets-admin/images/author/avatar.png" alt="avatar">
                            <h4 class="user-name dropdown-toggle" data-toggle="dropdown"><?= session()->get('peserta_nama') ?> <i class="fa fa-angle-down"></i></h4>
                            <div class="dropdown-menu">
                                <a class="dropdown-item logout-link" href="<?= base_url('logout') ?>">Keluar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- page title area end -->
            
            <div class="main-content-inner">
                <div class="row">
                    <div class="col-12 mt-5">
                        <div class="card" id="viewData">
                            <div class="card-body">
                                <h4 class="header-title mb-3"><i class="fa fa-list"></i> Daftar Paket Pelatihan</h4>
                                
                                <!-- Filter Lokasi -->
                                <div class="filter-section">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label for="filterLokasi"><i class="fa fa-map-marker"></i> Filter Berdasarkan Lokasi:</label>
                                                <select id="filterLokasi" class="form-control">
                                                    <option value="">-- Semua Lokasi --</option>
                                                    <?php if (!empty($lokasi_list)): ?>
                                                        <?php foreach ($lokasi_list as $lok): ?>
                                                            <?php if (!empty($lok['lokasi'])): ?>
                                                                <option value="<?= esc($lok['lokasi']) ?>" <?= (isset($peserta['lokasi']) && $peserta['lokasi'] == $lok['lokasi']) ? 'selected' : '' ?>>
                                                                    <?= esc(strtoupper($lok['lokasi'])) ?>
                                                                </option>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                                <small class="form-text text-muted">
                                                    <?php if (!empty($peserta['lokasi'])): ?>
                                                        <i class="fa fa-info-circle"></i> Lokasi default Anda: <strong><?= esc(strtoupper($peserta['lokasi'])) ?></strong>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-0">
                                                <label>&nbsp;</label>
                                                <div>
                                                    <button type="button" id="btnResetFilter" class="btn btn-secondary">
                                                        <i class="fa fa-refresh"></i> Reset Filter
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="data-tables">
                                    <?= form_open() ?>
                                    <table id="viewTable" class="table table-bordered table-striped">
                                        <thead class="text-capitalize">
                                            <tr>
                                                <th class="text-center" style="width: 50px;">No</th>
                                                <th class="text-center">Paket</th>
                                                <th class="text-center" style="width: 200px;">Harga</th>
                                                <th class="text-center">Fasilitas</th>
                                                <th class="text-center" style="width: 120px;">Aksi</th>
                                            </tr>
                                        </thead>
                                    </table>
                                    <?= form_close() ?>
                                </div>
                            </div>
                        </div>
                        <div id='formData' class='card d-none'></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- main content area end -->
        
        <!-- footer area start -->
        <footer>
            <div class="footer-area">
                <p>© <?= date('Y') ?> CV Pusat Latihan Jasmani. All rights reserved.</p>
            </div>
        </footer>
        <!-- footer area end -->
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
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- others plugins -->
    <script src="<?= base_url(); ?>assets-admin/js/plugins.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/scripts.js"></script>
    
    <?= $this->include('peserta/paket/js'); ?>
</body>

</html>
