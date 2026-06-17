<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Detail Penilaian Bulanan' ?></title>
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
        .info-box {
            border: 1px solid #e7e9ef;
            border-left: 4px solid var(--brand-red);
            border-radius: 6px;
            padding: 18px;
            height: 100%;
            background: #fff;
        }
        .metric-box {
            border: 1px solid #e7e9ef;
            border-radius: 6px;
            padding: 18px;
            height: 100%;
            background: #fff;
        }
        .metric-box strong {
            color: #111827;
            font-size: 24px;
        }
        .table td,
        .table th {
            vertical-align: middle;
        }
        .grade-badge {
            min-width: 52px;
            padding: 9px 12px;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <?php
        $nilai = static function (array $row, string $field): string {
            if (!isset($row[$field]) || $row[$field] === '' || $row[$field] === null) {
                return '-';
            }

            return number_format((float) $row[$field], 2, ',', '.');
        };

        $lampiran = $penilaian['lampiran'] ?? null;
        $lampiranUrl = $lampiran ? base_url('uploads/penilaian/' . $lampiran) : null;

        $lokasi = ($penilaian['lokasi_pelatihan'] ?? '') ?: ($penilaian['lokasi_jadwal'] ?? '-');
        $isLaki = strtoupper(substr((string) ($penilaian['jenis_kelamin'] ?? ''), 0, 1)) === 'L';
        $grade = \App\Models\PenilaianModel::gradeFromNilai((float) ($penilaian['nilai_akhir'] ?? 0));
    ?>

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
                            <h4 class="page-title pull-left">Detail Penilaian</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><a href="<?= base_url('peserta/penilaian') ?>">Penilaian</a></li>
                                <li><span>Detail</span></li>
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
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                                    <div>
                                        <h4 class="header-title mb-1">Penilaian Bulanan Final</h4>
                                        <p class="text-muted mb-0"><?= esc($nama_bulan ?? '') ?> <?= esc($penilaian['tahun'] ?? '') ?></p>
                                    </div>
                                    <span class="badge badge-success p-2">Final</span>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <div class="info-box">
                                            <h5 class="mb-3">Informasi Program</h5>
                                            <p class="mb-1"><strong><?= esc($penilaian['nama_paket'] ?? '-') ?></strong></p>
                                            <p class="mb-1">Lokasi: <?= esc($lokasi) ?></p>
                                            <p class="mb-1">Jadwal: <?= esc($penilaian['hari'] ?? '-') ?>, <?= esc($penilaian['jam_mulai'] ?? '-') ?> - <?= esc($penilaian['jam_selesai'] ?? '-') ?></p>
                                            <p class="mb-0">Instruktur: <?= esc($penilaian['nama_instruktur'] ?? '-') ?></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <div class="info-box">
                                            <h5 class="mb-3">Ringkasan Penilaian</h5>
                                            <p class="mb-1">Jenis Kelamin: <strong><?= $isLaki ? 'Laki-laki' : 'Perempuan' ?></strong></p>
                                            <p class="mb-1">Nilai Akhir: <strong><?= $nilai($penilaian, 'nilai_akhir') ?></strong></p>
                                            <p class="mb-0">
                                                Grade:
                                                <span class="badge badge-primary grade-badge"><?= esc($grade) ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Komponen</th>
                                                <th width="25%">Hasil</th>
                                                <th width="25%">Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Lari 12 Menit <small class="text-muted">(tidak masuk nilai akhir)</small></td>
                                                <td><?= $nilai($penilaian, 'lari') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_lari') ?></td>
                                            </tr>
                                            <?php if ($isLaki): ?>
                                            <tr>
                                                <td>Pull Up</td>
                                                <td><?= $nilai($penilaian, 'pull_up') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_pull_up') ?></td>
                                            </tr>
                                            <?php else: ?>
                                            <tr>
                                                <td>Chinning</td>
                                                <td><?= $nilai($penilaian, 'chinning') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_chinning') ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td>Sit Up</td>
                                                <td><?= $nilai($penilaian, 'sit_up') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_sit_up') ?></td>
                                            </tr>
                                            <tr>
                                                <td>Push Up</td>
                                                <td><?= $nilai($penilaian, 'push_up') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_push_up') ?></td>
                                            </tr>
                                            <tr>
                                                <td>Shuttle Run</td>
                                                <td><?= $nilai($penilaian, 'shuttle_run') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_shuttle_run') ?></td>
                                            </tr>
                                            <tr>
                                                <td>Renang 25m</td>
                                                <td><?= $nilai($penilaian, 'renang') ?></td>
                                                <td><?= $nilai($penilaian, 'nilai_renang') ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-3 mb-3">
                                        <div class="metric-box">
                                            <small class="text-muted d-block">Nilai Jasmani B</small>
                                            <strong><?= $nilai($penilaian, 'nilai_jasmani_b') ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="metric-box">
                                            <small class="text-muted d-block">Nilai Jasmani A &amp; B</small>
                                            <strong><?= $nilai($penilaian, 'nilai_jasmani_a_jasmani_b') ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="metric-box">
                                            <small class="text-muted d-block">Nilai Akhir</small>
                                            <strong><?= $nilai($penilaian, 'nilai_akhir') ?></strong>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="metric-box">
                                            <small class="text-muted d-block">Grade</small>
                                            <strong><?= esc($grade) ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-box mb-3">
                                    <h5 class="mb-3">Catatan Instruktur</h5>
                                    <p class="mb-0"><?= nl2br(esc($penilaian['catatan_instruktur'] ?? '-')) ?></p>
                                </div>

                                <div class="info-box mb-4">
                                    <h5 class="mb-3">Lampiran</h5>
                                    <?php if ($lampiranUrl): ?>
                                        <a href="<?= esc($lampiranUrl) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                            <i class="fa fa-download"></i> Lihat Lampiran
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada lampiran</span>
                                    <?php endif; ?>
                                </div>

                                <a href="<?= base_url('peserta/penilaian') ?>" class="btn btn-brand">
                                    <i class="fa fa-arrow-left"></i> Kembali ke Penilaian
                                </a>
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
