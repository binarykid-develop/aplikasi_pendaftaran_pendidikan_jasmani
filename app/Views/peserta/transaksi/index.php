<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Riwayat Transaksi' ?></title>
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
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="<?= base_url(); ?>assets-admin/js/vendor/modernizr-2.8.3.min.js"></script>
    <style>
        .table td, .table th {
            vertical-align: middle;
        }
        .btn-group-action {
            white-space: nowrap;
        }
        .btn-group-action .btn {
            margin: 2px;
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
                            <h4 class="page-title pull-left">Riwayat Transaksi</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><span>Transaksi</span></li>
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
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
                        <strong>Berhasil!</strong> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                        <strong>Error!</strong> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Data Table -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mb-4">Daftar Transaksi</h4>
                                <div class="table-responsive">
                                    <table id="dataTable" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th width="5%">No</th>
                                                <th width="15%">Kode Transaksi</th>
                                                <th width="20%">Nama Paket</th>
                                                <th width="13%">Total Bayar</th>
                                                <th width="15%">Tanggal</th>
                                                <th width="12%">Status</th>
                                                <th width="20%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($transaksi)): ?>
                                                <?php $no = 1; ?>
                                                <?php foreach ($transaksi as $item): ?>
                                                    <tr>
                                                        <td class="text-center"><?= $no++ ?></td>
                                                        <td><strong><?= esc($item['kode_transaksi']) ?></strong></td>
                                                        <td>
                                                            <?= esc($item['nama_paket']) ?>
                                                            <br><small class="text-muted"><?= esc($item['durasi_bulan']) ?> bulan</small>
                                                        </td>
                                                        <td class="text-right"><strong>Rp <?= number_format($item['total_bayar'], 0, ',', '.') ?></strong></td>
                                                        <td><?= date('d/m/Y H:i', strtotime($item['tanggal_transaksi'])) ?></td>
                                                        <td class="text-center">
                                                            <?php
                                                            $statusClass = '';
                                                            $statusText = '';
                                                            switch ($item['status_pembayaran']) {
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
                                                                    $statusText = ucfirst(str_replace('_', ' ', $item['status_pembayaran']));
                                                            }
                                                            ?>
                                                            <span class="badge <?= $statusClass ?> p-2"><?= $statusText ?></span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group-action">
                                                                <a href="<?= base_url('peserta/transaksi/detail/' . $item['id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail">
                                                                    <i class="fa fa-eye"></i> Detail
                                                                </a>
                                                                <?php if ($item['status_pembayaran'] == 'belum_bayar' || $item['status_pembayaran'] == 'ditolak'): ?>
                                                                    <a href="<?= base_url('peserta/transaksi/bayar/' . $item['id']) ?>" class="btn btn-primary btn-sm" title="Bayar Sekarang">
                                                                        <i class="fa fa-credit-card"></i> Bayar
                                                                    </a>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <div class="py-4">
                                                            <i class="fa fa-inbox fa-3x text-muted mb-3"></i>
                                                            <p class="text-muted">Belum ada transaksi</p>
                                                        </div>
                                                    </td>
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

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- others plugins -->
    <script src="<?= base_url(); ?>assets-admin/js/plugins.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/scripts.js"></script>

    <script>
        $(document).ready(function() {
            // Check if table has data
            var hasData = $('#dataTable tbody tr').length > 0 && $('#dataTable tbody tr td').attr('colspan') !== '7';
            
            if (hasData) {
                $('#dataTable').DataTable({
                    "responsive": true,
                    "language": {
                        "lengthMenu": "Tampilkan _MENU_ data per halaman",
                        "zeroRecords": "Data tidak ditemukan",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data tersedia",
                        "infoFiltered": "(difilter dari _MAX_ total data)",
                        "search": "Cari:",
                        "paginate": {
                            "first": "Pertama",
                            "last": "Terakhir",
                            "next": "Selanjutnya",
                            "previous": "Sebelumnya"
                        }
                    },
                    "order": [[4, "desc"]],
                    "columnDefs": [
                        { "orderable": false, "targets": [6] }
                    ],
                    "pageLength": 10,
                    "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Semua"]]
                });
            }

            // Show SweetAlert for flash messages
            <?php if (session()->getFlashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= session()->getFlashdata('success') ?>',
                    confirmButtonColor: '#3085d6',
                    timer: 3000
                });
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: '<?= session()->getFlashdata('error') ?>',
                    confirmButtonColor: '#d33'
                });
            <?php endif; ?>
        });
    </script>
</body>

</html>
