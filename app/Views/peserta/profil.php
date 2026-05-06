<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Profil Saya' ?></title>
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
                            <li>
                                <a href="<?= base_url('peserta/transaksi') ?>" aria-expanded="true">
                                    <i class="ti-receipt"></i><span>Transaksi Saya</span>
                                </a>
                            </li>
                            <li class="active">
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
                            <h4 class="page-title pull-left">Profil Saya</h4>
                            <ul class="breadcrumbs pull-left">
                                <li><a href="<?= base_url('peserta/dashboard') ?>">Home</a></li>
                                <li><span>Profil</span></li>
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

                <div class="row mt-5">
                    <!-- Foto Profil -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <?php
                                    $fotoUrl = (!empty($peserta['foto']) && file_exists('uploads/peserta/' . $peserta['foto']))
                                        ? base_url('uploads/peserta/' . $peserta['foto'])
                                        : base_url('assets-admin/images/author/avatar.png');
                                    ?>
                                    <img src="<?= $fotoUrl ?>" alt="Foto Profil" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                <h4><?= esc($peserta['nama_lengkap']) ?></h4>
                                <p class="text-muted mb-1"><?= esc($peserta['username']) ?></p>
                                <p class="text-muted"><i class="fa fa-envelope"></i> <?= esc($peserta['email']) ?></p>
                                <span class="badge badge-<?= $peserta['status'] == 'aktif' ? 'success' : 'secondary' ?> mb-3">
                                    <?= ucfirst($peserta['status']) ?>
                                </span>
                                
                                <hr>
                                
                                <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#modalUpdateFoto">
                                    <i class="fa fa-camera"></i> Ubah Foto
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Form Profil -->
                    <div class="col-lg-8">
                        <!-- Data Profil -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="header-title mb-4">
                                    <i class="ti-user"></i> Informasi Profil
                                </h4>

                                <form action="<?= base_url('peserta/profil/update') ?>" method="post">
                                    <?= csrf_field() ?>
                                    
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control <?= isset(session()->getFlashdata('errors')['nama_lengkap']) ? 'is-invalid' : '' ?>" 
                                                   id="nama_lengkap" name="nama_lengkap" 
                                                   value="<?= old('nama_lengkap', esc($peserta['nama_lengkap'])) ?>" required>
                                            <?php if (isset(session()->getFlashdata('errors')['nama_lengkap'])): ?>
                                                <div class="invalid-feedback"><?= session()->getFlashdata('errors')['nama_lengkap'] ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="username">Username</label>
                                            <input type="text" class="form-control" id="username" value="<?= esc($peserta['username']) ?>" disabled>
                                            <small class="form-text text-muted">Username tidak dapat diubah</small>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="email">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control <?= isset(session()->getFlashdata('errors')['email']) ? 'is-invalid' : '' ?>" 
                                                   id="email" name="email" 
                                                   value="<?= old('email', esc($peserta['email'])) ?>" required>
                                            <?php if (isset(session()->getFlashdata('errors')['email'])): ?>
                                                <div class="invalid-feedback"><?= session()->getFlashdata('errors')['email'] ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="no_telepon">No. Telepon <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control <?= isset(session()->getFlashdata('errors')['no_telepon']) ? 'is-invalid' : '' ?>" 
                                                   id="no_telepon" name="no_telepon" 
                                                   value="<?= old('no_telepon', esc($peserta['no_telepon'])) ?>" required>
                                            <?php if (isset(session()->getFlashdata('errors')['no_telepon'])): ?>
                                                <div class="invalid-feedback"><?= session()->getFlashdata('errors')['no_telepon'] ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="tanggal_lahir">Tanggal Lahir</label>
                                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                                                   value="<?= old('tanggal_lahir', esc($peserta['tanggal_lahir'])) ?>">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="jenis_kelamin">Jenis Kelamin</label>
                                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin">
                                                <option value="">-- Pilih --</option>
                                                <option value="L" <?= old('jenis_kelamin', $peserta['jenis_kelamin']) == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                                <option value="P" <?= old('jenis_kelamin', $peserta['jenis_kelamin']) == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="alamat">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= old('alamat', esc($peserta['alamat'])) ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="lokasi">Lokasi</label>
                                        <input type="text" class="form-control" id="lokasi" value="<?= esc($peserta['lokasi']) ?>" disabled>
                                        <small class="form-text text-muted">Lokasi ditentukan saat pendaftaran</small>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Simpan Perubahan
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Ubah Password -->
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mb-4">
                                    <i class="fa fa-lock"></i> Ubah Password
                                </h4>

                                <?php if (session()->getFlashdata('error_password')): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Error!</strong>
                                        <ul class="mb-0">
                                        <?php foreach (session()->getFlashdata('error_password') as $error): ?>
                                            <li><?= $error ?></li>
                                        <?php endforeach; ?>
                                        </ul>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <form action="<?= base_url('peserta/profil/updatePassword') ?>" method="post">
                                    <?= csrf_field() ?>
                                    
                                    <div class="form-group">
                                        <label for="password_lama">Password Lama <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password_lama" name="password_lama" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="password_baru">Password Baru <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="password_baru" name="password_baru" required>
                                        <small class="form-text text-muted">Minimal 6 karakter</small>
                                    </div>

                                    <div class="form-group">
                                        <label for="konfirmasi_password">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                                    </div>

                                    <button type="submit" class="btn btn-warning">
                                        <i class="fa fa-key"></i> Ubah Password
                                    </button>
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

    <!-- Modal Update Foto -->
    <div class="modal fade" id="modalUpdateFoto" tabindex="-1" role="dialog" aria-labelledby="modalUpdateFotoLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalUpdateFotoLabel">Ubah Foto Profil</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('peserta/profil/updateFoto') ?>" method="post" enctype="multipart/form-data" id="formUpdateFoto">
                    <?= csrf_field() ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="foto">Pilih Foto <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                            <small class="form-text text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                        </div>

                        <div class="form-group">
                            <div id="preview-foto" style="display: none;">
                                <img id="preview-foto-image" src="" alt="Preview" class="img-fluid img-thumbnail" style="max-height: 300px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-upload"></i> Upload Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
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
            // Preview foto before upload
            $('#foto').on('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#preview-foto-image').attr('src', e.target.result);
                        $('#preview-foto').show();
                    }
                    reader.readAsDataURL(file);
                } else {
                    $('#preview-foto').hide();
                }
            });

            // Show SweetAlert for flash messages
            <?php if (session()->getFlashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= session()->getFlashdata('success') ?>',
                    confirmButtonColor: '#3085d6'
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

            // Form update foto validation
            $('#formUpdateFoto').on('submit', function(e) {
                const fileInput = $('#foto')[0];
                
                if (!fileInput.files.length) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih file foto',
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
            });
        });
    </script>
</body>

</html>
