<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?? 'Login Peserta' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets-front/images/logo-puslatjas.png') ?>">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/metisMenu.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/slicknav.min.css">
    <!-- amchart css -->
    <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
    <!-- others css -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/typography.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/default-css.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/styles.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/responsive.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- modernizr css -->
    <script src="<?= base_url(); ?>assets-admin/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
    <!-- preloader area start -->
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <!-- preloader area end -->
    <!-- login area start -->
    <div class="login-area login-s2">
        <div class="container">
            <div class="login-box ptb--100">
                <form id="loginForm">
                    <div class="login-form-head">
                        <img src="<?= base_url('assets-front/images/logo-puslatjas.png') ?>" alt="Logo Puslat Jas" style="height: 60px; width: auto; margin-bottom: 12px;">
                        <h4>Login Peserta</h4>
                        <p>Silakan login untuk mengakses dashboard peserta</p>
                    </div>
                    <div class="login-form-body">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> <?= session()->getFlashdata('error') ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> <?= session()->getFlashdata('success') ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-gp">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                            <i class="ti-user"></i>
                        </div>
                        <div class="form-gp">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                            <i class="ti-lock"></i>
                        </div>
                        <div class="row mb-4 rmber-area">
                            <div class="col-6">
                                <div class="custom-control custom-checkbox mr-sm-2">
                                    <input type="checkbox" class="custom-control-input" id="customControlAutosizing">
                                    <label class="custom-control-label" for="customControlAutosizing">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <a href="<?= base_url('/') ?>">Kembali ke Beranda</a>
                            </div>
                        </div>
                        <div class="submit-btn-area">
                            <button id="form_submit" type="submit">Login <i class="ti-arrow-right"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- login area end -->

    <!-- jquery latest version -->
    <script src="<?= base_url(); ?>assets-admin/js/vendor/jquery-2.2.4.min.js"></script>
    <!-- bootstrap 4 js -->
    <script src="<?= base_url(); ?>assets-admin/js/popper.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/bootstrap.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/owl.carousel.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/metisMenu.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/jquery.slimscroll.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/jquery.slicknav.min.js"></script>

    <!-- others plugins -->
    <script src="<?= base_url(); ?>assets-admin/js/plugins.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/scripts.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Login Script -->
    <script>
        $(document).ready(function() {
            // Tampilkan SweetAlert jika ada pesan error dari session
            <?php if (session()->getFlashdata('error')): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal!',
                    text: '<?= session()->getFlashdata('error') ?>',
                    confirmButtonColor: '#d33'
                });
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('success')): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?= session()->getFlashdata('success') ?>',
                    confirmButtonColor: '#3085d6'
                });
            <?php endif; ?>
            
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                
                const username = $('#username').val();
                const password = $('#password').val();
                
                // Validasi client-side
                if (!username || !password) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Username dan Password harus diisi!',
                        confirmButtonColor: '#3085d6'
                    });
                    return;
                }
                
                // Disable button saat proses login
                $('#form_submit').prop('disabled', true).html('Loading... <i class="ti-reload"></i>');
                
                // Kirim request
                $.ajax({
                    url: '<?= base_url('peserta/login/proses') ?>',
                    type: 'POST',
                    data: {
                        username: username,
                        password: password
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.href = response.redirect;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Gagal!',
                                text: response.message,
                                confirmButtonColor: '#d33'
                            });
                            $('#form_submit').prop('disabled', false).html('Login <i class="ti-arrow-right"></i>');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Jika bukan AJAX response (form submit biasa), reload halaman
                        if (xhr.status === 302 || xhr.status === 0) {
                            window.location.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Terjadi kesalahan sistem. Silakan coba lagi.',
                                confirmButtonColor: '#d33'
                            });
                            $('#form_submit').prop('disabled', false).html('Login <i class="ti-arrow-right"></i>');
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>
