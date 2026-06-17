<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Penilaian Bulanan' ?></title>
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
    <style>
        :root {
            --brand-red: #b20000;
        }
        .filter-panel {
            background: #fff;
            border: 1px solid #e7e9ef;
            border-radius: 6px;
            padding: 18px;
        }
        .btn-brand {
            background: var(--brand-red);
            border-color: var(--brand-red);
            color: #fff;
        }
        .btn-brand:hover,
        .btn-brand:focus {
            background: #8f0000;
            border-color: #8f0000;
            color: #fff;
        }
        .summary-card {
            border: 1px solid #e7e9ef;
            border-left: 4px solid var(--brand-red);
            border-radius: 6px;
            box-shadow: 0 8px 20px rgba(21, 29, 43, 0.05);
        }
        .summary-card .icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(178, 0, 0, 0.1);
            color: var(--brand-red);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .summary-card h3 {
            font-size: 28px;
            margin-bottom: 0;
        }
        .table td,
        .table th {
            vertical-align: middle;
        }
        .grade-pill {
            min-width: 44px;
            padding: 8px 10px;
            font-weight: 700;
        }
        .empty-state {
            padding: 42px 12px;
        }
        .empty-state i {
            color: #c7ccd8;
        }
    </style>
</head>

<body>
    <div class="page-container">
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
                            <?= view('peserta/partials/menu', ['active' => 'penilaian']) ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <div class="main-content">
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

            <div class="page-title-area">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div class="breadcrumbs-area clearfix">
                            <h4 class="page-title pull-left">Penilaian Bulanan</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><span>Penilaian</span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-6 clearfix">
                        <div class="user-profile pull-right">
                            <img class="avatar user-thumb" src="<?= base_url(); ?>assets-admin/images/author/avatar.png" alt="avatar">
                            <h4 class="user-name dropdown-toggle" data-toggle="dropdown">
                                <?= esc(session()->get('peserta_nama')) ?> <i class="fa fa-angle-down"></i>
                            </h4>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?= base_url('peserta/profil') ?>">Profil</a>
                                <a class="dropdown-item" href="<?= base_url('peserta/logout') ?>">Keluar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-content-inner">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                        <?= esc(session()->getFlashdata('error')) ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="row mt-5">
                    <div class="col-12">
                        <div class="filter-panel">
                            <form method="get" action="<?= base_url('peserta/penilaian') ?>">
                                <div class="row align-items-end">
                                    <div class="col-lg-4 col-md-6">
                                        <div class="form-group mb-lg-0">
                                            <label for="bulan">Bulan</label>
                                            <select name="bulan" id="bulan" class="form-control">
                                                <option value="">Semua Bulan</option>
                                                <?php foreach ($bulan_options as $key => $label): ?>
                                                    <option value="<?= $key ?>" <?= (int) ($bulan ?? 0) === (int) $key ? 'selected' : '' ?>>
                                                        <?= esc($label) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <div class="form-group mb-lg-0">
                                            <label for="tahun">Tahun</label>
                                            <select name="tahun" id="tahun" class="form-control">
                                                <option value="">Semua Tahun</option>
                                                <?php foreach ($tahun_options as $item): ?>
                                                    <option value="<?= $item ?>" <?= (int) ($tahun ?? 0) === (int) $item ? 'selected' : '' ?>>
                                                        <?= esc($item) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-md-12">
                                        <button type="submit" class="btn btn-brand mt-3 mt-lg-0">
                                            <i class="fa fa-filter"></i> Terapkan Filter
                                        </button>
                                        <a href="<?= base_url('peserta/penilaian') ?>" class="btn btn-light mt-3 mt-lg-0">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card summary-card h-100">
                            <div class="card-body">
                                <span class="icon"><i class="fa fa-list-alt"></i></span>
                                <h6 class="text-muted mt-3 mb-1">Penilaian Final</h6>
                                <h3><?= esc($statistik['total'] ?? 0) ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card summary-card h-100">
                            <div class="card-body">
                                <span class="icon"><i class="fa fa-line-chart"></i></span>
                                <h6 class="text-muted mt-3 mb-1">Rata-rata</h6>
                                <h3><?= number_format((float) ($statistik['rata_rata'] ?? 0), 2, ',', '.') ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card summary-card h-100">
                            <div class="card-body">
                                <span class="icon"><i class="fa fa-star"></i></span>
                                <h6 class="text-muted mt-3 mb-1">Nilai Terakhir</h6>
                                <h3>
                                    <?= ($statistik['nilai_terakhir'] ?? null) !== null ? number_format((float) $statistik['nilai_terakhir'], 2, ',', '.') : '-' ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card summary-card h-100">
                            <div class="card-body">
                                <span class="icon"><i class="fa fa-trophy"></i></span>
                                <h6 class="text-muted mt-3 mb-1">Grade Terakhir</h6>
                                <h3><?= esc($statistik['grade_terakhir'] ?? '-') ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                                    <div>
                                        <h4 class="header-title mb-1">Daftar Penilaian Final</h4>
                                        <p class="text-muted mb-0">Hasil yang sudah difinalisasi admin.</p>
                                    </div>
                                    <span class="badge badge-success p-2">Final</span>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="14%">Periode</th>
                                                <th>Paket</th>
                                                <th width="16%">Lokasi</th>
                                                <th width="16%">Jenis Evaluasi</th>
                                                <th width="12%">Nilai Akhir</th>
                                                <th width="10%">Grade</th>
                                                <th width="18%">Instruktur</th>
                                                <th width="10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($penilaian)): ?>
                                                <?php foreach ($penilaian as $row): ?>
                                                    <?php
                                                        $periodeBulan = $bulan_options[(int) ($row['bulan'] ?? 0)] ?? ($row['bulan'] ?? '-');
                                                        $lokasi = ($row['lokasi_pelatihan'] ?? '') ?: ($row['lokasi_jadwal'] ?? '-');
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <strong><?= esc($periodeBulan) ?></strong><br>
                                                            <small class="text-muted"><?= esc($row['tahun'] ?? '-') ?></small>
                                                        </td>
                                                        <td><?= esc($row['nama_paket'] ?? '-') ?></td>
                                                        <td><?= esc($lokasi) ?></td>
                                                        <td><?= esc($row['jenis_evaluasi'] ?? '-') ?></td>
                                                        <td>
                                                            <?= isset($row['nilai_akhir']) && $row['nilai_akhir'] !== null ? number_format((float) $row['nilai_akhir'], 2, ',', '.') : '-' ?>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-primary grade-pill">
                                                                <?= esc($row['grade'] ?? '-') ?>
                                                            </span>
                                                        </td>
                                                        <td><?= esc($row['nama_instruktur'] ?? '-') ?></td>
                                                        <td>
                                                            <a href="<?= base_url('peserta/penilaian/detail/' . $row['id']) ?>" class="btn btn-sm btn-info">
                                                                <i class="fa fa-eye"></i> Detail
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">
                                                        <div class="empty-state">
                                                            <i class="fa fa-file-text-o fa-3x mb-3"></i>
                                                            <p class="text-muted mb-0">Belum ada penilaian final untuk ditampilkan.</p>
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

        <footer>
            <div class="footer-area">
                <p>&copy; <?= date('Y') ?> Sistem Kursus Pusat Latihan Jasmani</p>
            </div>
        </footer>
    </div>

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
