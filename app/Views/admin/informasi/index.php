<?= $this->extend('admin/layout/main_layout'); ?>
<!-- MAIN CONTENT -->
<?= $this->section('content') ?>
<!-- page title area start -->
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Informasi Aplikasi</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li><span>Informasi</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            <div class="user-profile pull-right">
                <img class="avatar user-thumb" src="<?= base_url(); ?>assets-admin/images/author/avatar.png" alt="avatar">
                <h4 class="user-name dropdown-toggle" data-toggle="dropdown"><?= session()->get('nama') ?> <i class="fa fa-angle-down"></i></h4>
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
    <div class="row">
        <div class="col-lg-12 mt-5">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mb-4">
                        <i class="fa fa-info-circle"></i> Tentang Aplikasi Pendaftaran Pendidikan Jasmani
                    </h4>
                    
                    <!-- Overview Section -->
                    <div class="alert alert-primary" role="alert">
                        <h5 class="alert-heading"><i class="fa fa-bullhorn"></i> Selamat Datang!</h5>
                        <p class="mb-0">
                            Aplikasi Pendaftaran Pendidikan Jasmani adalah sistem manajemen terpadu untuk mengelola 
                            program pelatihan olahraga dan kebugaran secara profesional dan terstruktur.
                        </p>
                    </div>

                    <!-- Main Features -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5 class="mb-3"><i class="fa fa-star text-warning"></i> Fitur Utama Aplikasi</h5>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                <i class="fa fa-users"></i> Manajemen Peserta
                                            </div>
                                            <div class="text-sm text-gray-800">
                                                Kelola data peserta pelatihan dengan sistem pendaftaran online yang mudah dan terstruktur.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                <i class="fa fa-clipboard-list"></i> Paket Pelatihan
                                            </div>
                                            <div class="text-sm text-gray-800">
                                                Berbagai pilihan paket pelatihan yang dapat disesuaikan dengan kebutuhan dan tingkat kemampuan peserta.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                <i class="fa fa-chalkboard-teacher"></i> Manajemen Instruktur
                                            </div>
                                            <div class="text-sm text-gray-800">
                                                Kelola data instruktur profesional dengan profil lengkap dan spesialisasi pelatihan.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                <i class="fa fa-money-bill-wave"></i> Transaksi Pembayaran
                                            </div>
                                            <div class="text-sm text-gray-800">
                                                Sistem pembayaran terintegrasi dengan verifikasi otomatis untuk kemudahan transaksi.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Benefits Section -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5 class="mb-3"><i class="fa fa-check-circle text-success"></i> Keunggulan Sistem</h5>
                            <div class="card">
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <i class="fa fa-check text-success"></i> 
                                            <strong>Pendaftaran Online:</strong> Peserta dapat mendaftar kapan saja dan di mana saja melalui sistem online
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fa fa-check text-success"></i> 
                                            <strong>Dashboard Interaktif:</strong> Monitoring data real-time dengan visualisasi yang informatif
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fa fa-check text-success"></i> 
                                            <strong>Manajemen Terpusat:</strong> Semua data peserta, instruktur, dan transaksi dalam satu sistem terintegrasi
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fa fa-check text-success"></i> 
                                            <strong>Notifikasi Otomatis:</strong> Sistem notifikasi untuk update status pendaftaran dan pembayaran
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fa fa-check text-success"></i> 
                                            <strong>Keamanan Data:</strong> Sistem keamanan berlapis dengan enkripsi data dan session management
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fa fa-check text-success"></i> 
                                            <strong>Laporan Lengkap:</strong> Generate laporan pendaftaran dan keuangan dengan mudah
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Technical Information -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5 class="mb-3"><i class="fa fa-cogs text-info"></i> Informasi Teknis</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        <tr>
                                            <th width="30%">Framework</th>
                                            <td>CodeIgniter 4</td>
                                        </tr>
                                        <tr>
                                            <th>Database</th>
                                            <td>MySQL</td>
                                        </tr>
                                        <tr>
                                            <th>Frontend</th>
                                            <td>Bootstrap 4, jQuery, DataTables, SweetAlert2</td>
                                        </tr>
                                        <tr>
                                            <th>Fitur Keamanan</th>
                                            <td>Session-based Authentication, Password Hashing, CSRF Protection</td>
                                        </tr>
                                        <tr>
                                            <th>Versi Aplikasi</th>
                                            <td>1.0.0</td>
                                        </tr>
                                        <tr>
                                            <th>Tahun Pengembangan</th>
                                            <td>2026</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Module Information -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5 class="mb-3"><i class="fa fa-th-large text-primary"></i> Modul Aplikasi</h5>
                            <div class="accordion" id="accordionModules">
                                <!-- Dashboard -->
                                <div class="card">
                                    <div class="card-header" id="headingDashboard">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseDashboard">
                                                <i class="fa fa-tachometer-alt"></i> Dashboard
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapseDashboard" class="collapse show" data-parent="#accordionModules">
                                        <div class="card-body">
                                            Halaman utama dengan statistik pendaftaran, peserta, transaksi, dan visualisasi data dalam bentuk chart.
                                        </div>
                                    </div>
                                </div>

                                <!-- Pendaftaran -->
                                <div class="card">
                                    <div class="card-header" id="headingPendaftaran">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsePendaftaran">
                                                <i class="fa fa-file-alt"></i> Pendaftaran
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapsePendaftaran" class="collapse" data-parent="#accordionModules">
                                        <div class="card-body">
                                            Kelola pendaftaran baru dengan fitur approval/reject, view detail pendaftaran, dan status tracking.
                                        </div>
                                    </div>
                                </div>

                                <!-- Peserta -->
                                <div class="card">
                                    <div class="card-header" id="headingPeserta">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsePeserta">
                                                <i class="fa fa-users"></i> Peserta
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapsePeserta" class="collapse" data-parent="#accordionModules">
                                        <div class="card-body">
                                            Manajemen data peserta yang sudah terdaftar, aktivasi/non-aktivasi akun, dan view detail profil peserta.
                                        </div>
                                    </div>
                                </div>

                                <!-- Instruktur -->
                                <div class="card">
                                    <div class="card-header" id="headingInstruktur">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseInstruktur">
                                                <i class="fa fa-chalkboard-teacher"></i> Instruktur
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapseInstruktur" class="collapse" data-parent="#accordionModules">
                                        <div class="card-body">
                                            CRUD lengkap untuk manajemen data instruktur termasuk foto profil, spesialisasi, dan status keaktifan.
                                        </div>
                                    </div>
                                </div>

                                <!-- Paket -->
                                <div class="card">
                                    <div class="card-header" id="headingPaket">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsePaket">
                                                <i class="fa fa-box"></i> Paket Pelatihan
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapsePaket" class="collapse" data-parent="#accordionModules">
                                        <div class="card-body">
                                            Kelola paket pelatihan dengan harga, durasi, dan benefit yang bisa dipilih oleh peserta.
                                        </div>
                                    </div>
                                </div>

                                <!-- Transaksi -->
                                <div class="card">
                                    <div class="card-header" id="headingTransaksi">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTransaksi">
                                                <i class="fa fa-money-check-alt"></i> Transaksi
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapseTransaksi" class="collapse" data-parent="#accordionModules">
                                        <div class="card-body">
                                            Verifikasi pembayaran, tracking status transaksi, dan manajemen bukti pembayaran dari peserta.
                                        </div>
                                    </div>
                                </div>

                                <!-- Pengguna -->
                                <div class="card">
                                    <div class="card-header" id="headingPengguna">
                                        <h6 class="mb-0">
                                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapsePengguna">
                                                <i class="fa fa-user-shield"></i> Pengguna
                                            </button>
                                        </h6>
                                    </div>
                                    <div id="collapsePengguna" class="collapse" data-parent="#accordionModules">
                                        <div class="card-body">
                                            Manajemen user admin dengan CRUD lengkap, pengaturan role, dan aktivasi/non-aktivasi akun.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact/Support Section -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-info" role="alert">
                                <h5 class="alert-heading"><i class="fa fa-life-ring"></i> Bantuan & Dukungan</h5>
                                <p>
                                    Jika Anda memerlukan bantuan atau mengalami kendala dalam menggunakan aplikasi, 
                                    silakan hubungi administrator sistem atau tim IT support.
                                </p>
                                <hr>
                                <p class="mb-0">
                                    <i class="fa fa-envelope"></i> Email: support@pelatihanjasmani.com<br>
                                    <i class="fa fa-phone"></i> Telp: (021) 1234-5678
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
