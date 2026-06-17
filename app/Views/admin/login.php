<?php
$brandColor = '#b20000';
$brandColorDark = '#7f0000';
$brandColorDeep = '#260404';
$logoImage = base_url('assets-front/images/logo-puslatjas.png');
$heroImage = base_url('assets-front/images/home-hero-training.png');
$errorMessage = session()->getFlashdata('error');
$successMessage = session()->getFlashdata('message');
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Login - PUSLATJAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/png" href="<?= $logoImage ?>">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets-admin/css/sweetalert2.min.css">
    <style>
        :root {
            --auth-brand: <?= $brandColor ?>;
            --auth-brand-dark: <?= $brandColorDark ?>;
            --auth-brand-deep: <?= $brandColorDeep ?>;
            --auth-ink: #101827;
            --auth-muted: #667085;
            --auth-line: #e4e7ec;
            --auth-soft: #fff5f5;
            --auth-panel: #ffffff;
            --auth-page: #f7f8fb;
        }

        * {
            box-sizing: border-box;
            letter-spacing: 0;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            color: var(--auth-ink);
            background: var(--auth-page);
            font-family: Poppins, Lato, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: var(--auth-brand);
            transition: color .18s ease, border-color .18s ease, background-color .18s ease;
        }

        a:hover {
            color: var(--auth-brand-dark);
            text-decoration: none;
        }

        .auth-page {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: minmax(390px, .9fr) minmax(520px, 1.1fr);
            background:
                linear-gradient(135deg, #ffffff 0%, #f7f8fb 48%, #fff4f4 100%);
        }

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(28px, 5vw, 72px);
        }

        .login-card {
            width: min(100%, 456px);
            background: var(--auth-panel);
            border: 1px solid rgba(16, 24, 39, .08);
            border-radius: 8px;
            box-shadow: 0 24px 70px rgba(16, 24, 39, .12);
            padding: clamp(26px, 4vw, 38px);
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: var(--auth-ink);
            margin-bottom: 28px;
        }

        .brand-lockup:hover {
            color: var(--auth-ink);
        }

        .brand-lockup__mark {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            overflow: hidden;
            flex: 0 0 auto;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid rgba(178, 0, 0, .14);
            box-shadow: 0 12px 28px rgba(178, 0, 0, .12);
        }

        .brand-lockup__mark img {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .brand-lockup__text strong,
        .brand-lockup__text span {
            display: block;
        }

        .brand-lockup__text strong {
            font-size: 20px;
            line-height: 1.15;
            font-weight: 800;
        }

        .brand-lockup__text span {
            color: var(--auth-muted);
            font-size: 13px;
            margin-top: 3px;
        }

        .login-heading {
            margin-bottom: 24px;
        }

        .login-heading h1 {
            margin: 0 0 10px;
            color: var(--auth-ink);
            font-size: clamp(28px, 3vw, 34px);
            line-height: 1.12;
            font-weight: 800;
        }

        .login-heading p {
            margin: 0;
            color: var(--auth-muted);
            font-size: 15px;
            line-height: 1.65;
        }

        .system-strip {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            margin: 0 0 24px;
            padding: 10px 12px;
            border: 1px solid rgba(178, 0, 0, .14);
            border-radius: 8px;
            background: var(--auth-soft);
            color: var(--auth-brand-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .system-strip i {
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 6px;
            background: var(--auth-brand);
            color: #ffffff;
            font-size: 12px;
        }

        .alert {
            border-radius: 8px;
            border-width: 1px;
            font-size: 14px;
        }

        .auth-field {
            margin-bottom: 18px;
        }

        .auth-field label {
            display: block;
            margin-bottom: 8px;
            color: #344054;
            font-size: 13px;
            font-weight: 700;
        }

        .auth-input-wrap {
            position: relative;
        }

        .auth-input-wrap .field-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #98a2b3;
            font-size: 16px;
            pointer-events: none;
        }

        .auth-field input {
            width: 100%;
            height: 52px;
            padding: 0 48px 0 46px;
            color: var(--auth-ink);
            background: #ffffff;
            border: 1px solid #d8dee9;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .auth-field input::placeholder {
            color: #98a2b3;
            font-weight: 400;
        }

        .auth-field input:focus {
            border-color: var(--auth-brand);
            box-shadow: 0 0 0 4px rgba(178, 0, 0, .1);
            outline: none;
        }

        .password-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            transform: translateY(-50%);
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #667085;
            cursor: pointer;
            transition: background-color .18s ease, color .18s ease;
        }

        .password-toggle:hover,
        .password-toggle:focus {
            background: #f2f4f7;
            color: var(--auth-brand);
            outline: none;
        }

        .auth-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 6px 0 22px;
            color: var(--auth-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .auth-actions a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 32px;
            font-weight: 700;
        }

        .submit-btn-area button {
            width: 100%;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 8px;
            background: var(--auth-brand);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 16px 30px rgba(178, 0, 0, .24);
            transition: background-color .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .submit-btn-area button:hover,
        .submit-btn-area button:focus {
            background: var(--auth-brand-dark);
            box-shadow: 0 18px 36px rgba(178, 0, 0, .28);
            outline: none;
        }

        .submit-btn-area button:active {
            transform: translateY(1px);
        }

        .submit-btn-area button:disabled {
            cursor: not-allowed;
            opacity: .78;
            box-shadow: none;
        }

        .auth-register {
            margin: 20px 0 0;
            padding-top: 18px;
            border-top: 1px solid var(--auth-line);
            color: var(--auth-muted);
            font-size: 14px;
            line-height: 1.6;
            text-align: center;
        }

        .auth-register a {
            font-weight: 800;
        }

        .auth-visual {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 100vh;
            min-height: 100dvh;
            overflow: hidden;
            color: #ffffff;
            background: var(--auth-brand-deep);
        }

        .auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(38, 4, 4, .2) 0%, rgba(38, 4, 4, .74) 78%),
                linear-gradient(90deg, rgba(38, 4, 4, .96) 0%, rgba(38, 4, 4, .46) 44%, rgba(38, 4, 4, .1) 100%),
                url('<?= $heroImage ?>') center/cover no-repeat;
            transform: scale(1.01);
        }

        .auth-visual::after {
            content: "";
            position: absolute;
            inset: 0;
            border-left: 1px solid rgba(255, 255, 255, .12);
            background: linear-gradient(135deg, rgba(178, 0, 0, .42), rgba(255, 255, 255, 0) 42%);
            pointer-events: none;
        }

        .auth-visual__content {
            position: relative;
            z-index: 1;
            width: min(100%, 680px);
            padding: clamp(34px, 6vw, 72px);
        }

        .visual-kicker {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 36px;
            padding: 8px 11px;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 8px;
            background: rgba(255, 255, 255, .1);
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            backdrop-filter: blur(8px);
        }

        .visual-kicker i {
            color: #ffd5d5;
        }

        .auth-visual h2 {
            margin: 22px 0 14px;
            color: #ffffff;
            font-size: clamp(42px, 5vw, 64px);
            line-height: .98;
            font-weight: 900;
        }

        .auth-visual p {
            max-width: 590px;
            margin: 0;
            color: rgba(255, 255, 255, .84);
            font-size: 17px;
            line-height: 1.7;
        }

        .visual-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1px;
            margin-top: 34px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 8px;
            overflow: hidden;
            background: rgba(255, 255, 255, .16);
        }

        .visual-metrics div {
            min-height: 92px;
            padding: 18px;
            background: rgba(22, 7, 7, .5);
            backdrop-filter: blur(10px);
        }

        .visual-metrics strong,
        .visual-metrics span {
            display: block;
        }

        .visual-metrics strong {
            color: #ffffff;
            font-size: 22px;
            line-height: 1;
            font-weight: 900;
        }

        .visual-metrics span {
            margin-top: 9px;
            color: rgba(255, 255, 255, .74);
            font-size: 12px;
            line-height: 1.45;
            font-weight: 700;
        }

        @media (max-width: 991.98px) {
            .auth-page {
                grid-template-columns: 1fr;
                background:
                    linear-gradient(180deg, rgba(38, 4, 4, .8) 0%, rgba(178, 0, 0, .58) 220px, rgba(247, 248, 251, .96) 221px),
                    url('<?= $heroImage ?>') center top/cover no-repeat;
            }

            .auth-panel {
                align-items: flex-start;
                min-height: 100vh;
                min-height: 100dvh;
                padding: 28px 18px 34px;
            }

            .login-card {
                margin-top: 18px;
            }

            .auth-visual {
                display: none;
            }
        }

        @media (max-width: 575.98px) {
            .login-card {
                padding: 24px 18px;
            }

            .brand-lockup {
                gap: 12px;
                margin-bottom: 22px;
            }

            .brand-lockup__mark {
                width: 50px;
                height: 50px;
            }

            .brand-lockup__mark img {
                width: 41px;
                height: 41px;
            }

            .brand-lockup__text strong {
                font-size: 18px;
            }

            .login-heading h1 {
                font-size: 26px;
            }

            .auth-actions {
                align-items: flex-start;
                flex-direction: column;
                gap: 6px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-page">
        <section class="auth-panel" aria-label="Form login PUSLATJAS">
            <div class="login-card">
                <a href="<?= base_url('/') ?>" class="brand-lockup" aria-label="Ke beranda PUSLATJAS">
                    <span class="brand-lockup__mark">
                        <img src="<?= $logoImage ?>" alt="PUSLATJAS">
                    </span>
                    <span class="brand-lockup__text">
                        <strong>PUSLATJAS</strong>
                        <span>Portal Pendidikan Jasmani</span>
                    </span>
                </a>

                <div class="login-heading">
                    <h1>Masuk akun</h1>
                    <p>Gunakan username atau email untuk mengakses dashboard sesuai peran akun.</p>
                </div>

                <div class="system-strip">
                    <i class="fa fa-shield"></i>
                    <span>Akses admin, peserta, dan instruktur</span>
                </div>

                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> <?= esc($errorMessage) ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($successMessage): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Berhasil!</strong> <?= esc($successMessage) ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <form id="loginForm" action="<?= base_url('login/proses') ?>" method="post" novalidate>
                    <div class="auth-field">
                        <label for="username">Username / Email</label>
                        <div class="auth-input-wrap">
                            <i class="fa fa-user-o field-icon"></i>
                            <input type="text" id="username" name="username" placeholder="Masukkan username atau email" autocomplete="username" required>
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>
                        <div class="auth-input-wrap">
                            <i class="fa fa-lock field-icon"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                            <button class="password-toggle" id="togglePassword" type="button" aria-label="Tampilkan password" title="Tampilkan password">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="auth-actions">
                        <a href="<?= base_url('/') ?>">
                            <i class="fa fa-arrow-left"></i>
                            Beranda
                        </a>
                        <a href="<?= base_url('pendaftaran') ?>">
                            Daftar peserta
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="submit-btn-area">
                        <button id="form_submit" type="submit">
                            <span>Login</span>
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>
                </form>

                <p class="auth-register">
                    Belum memiliki akun peserta?
                    <a href="<?= base_url('pendaftaran') ?>">Mulai pendaftaran</a>
                </p>
            </div>
        </section>

        <aside class="auth-visual" aria-label="Ringkasan PUSLATJAS">
            <div class="auth-visual__content">
                <span class="visual-kicker">
                    <i class="fa fa-bolt"></i>
                    Est. 2019
                </span>
                <h2>PUSLATJAS</h2>
                <p>Sistem terpadu untuk mengelola pendaftaran, verifikasi peserta, dan aktivitas pelatihan jasmani di setiap cabang.</p>

                <div class="visual-metrics" aria-label="Ringkasan layanan">
                    <div>
                        <strong>4</strong>
                        <span>Lokasi latihan</span>
                    </div>
                    <div>
                        <strong>Online</strong>
                        <span>Pendaftaran peserta</span>
                    </div>
                    <div>
                        <strong>Admin</strong>
                        <span>Verifikasi cabang</span>
                    </div>
                </div>
            </div>
        </aside>
    </main>

    <script src="<?= base_url(); ?>assets-admin/js/vendor/jquery-2.2.4.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/popper.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/bootstrap.min.js"></script>
    <script src="<?= base_url(); ?>assets-admin/js/sweetalert2.min.js"></script>
    <script>
        $(document).ready(function() {
            const brandColor = '<?= $brandColor ?>';
            const defaultButtonHtml = '<span>Login</span><i class="fa fa-arrow-right"></i>';
            const loadingButtonHtml = '<span>Memproses</span><i class="fa fa-circle-o-notch fa-spin"></i>';

            function resetSubmitButton() {
                $('#form_submit').prop('disabled', false).html(defaultButtonHtml);
            }

            $('#togglePassword').on('click', function() {
                const passwordField = $('#password');
                const shouldShow = passwordField.attr('type') === 'password';

                passwordField.attr('type', shouldShow ? 'text' : 'password');
                $(this)
                    .attr('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password')
                    .attr('title', shouldShow ? 'Sembunyikan password' : 'Tampilkan password')
                    .find('i')
                    .toggleClass('fa-eye fa-eye-slash');
            });

            <?php if ($errorMessage): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Akses Ditolak!',
                    text: <?= json_encode($errorMessage, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                    confirmButtonColor: brandColor
                });
            <?php endif; ?>

            <?php if ($successMessage): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: <?= json_encode($successMessage, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                    confirmButtonColor: brandColor
                });
            <?php endif; ?>

            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const username = $('#username').val().trim();
                const password = $('#password').val();

                if (!username || !password) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Username dan password harus diisi.',
                        confirmButtonColor: brandColor
                    });
                    return;
                }

                $('#form_submit').prop('disabled', true).html(loadingButtonHtml);

                $.ajax({
                    url: form.attr('action'),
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
                            return;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Login Gagal!',
                            text: response.message || 'Username/Email atau password salah.',
                            confirmButtonColor: brandColor
                        });
                        resetSubmitButton();
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan sistem. Silakan coba lagi.',
                            confirmButtonColor: brandColor
                        });
                        resetSubmitButton();
                    }
                });
            });
        });
    </script>
</body>

</html>
