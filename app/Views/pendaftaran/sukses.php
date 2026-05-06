<?= $this->extend('front/layout'); ?>

<?= $this->section('content') ?>

<!-- Success Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-5">
                        <!-- Success Icon -->
                        <div class="mb-4">
                            <div class="success-checkmark mx-auto mb-4">
                                <div class="check-icon">
                                    <span class="icon-line line-tip"></span>
                                    <span class="icon-line line-long"></span>
                                    <div class="icon-circle"></div>
                                    <div class="icon-fix"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <h2 class="fw-bold text-success mb-3">
                            <i class="fas fa-check-circle"></i> Pendaftaran Berhasil!
                        </h2>
                        <p class="lead text-muted mb-4">
                            <?php if (session()->has('nama')): ?>
                                Terima kasih <strong><?= esc(session('nama')) ?></strong>, data Anda telah berhasil disimpan!
                            <?php else: ?>
                                Terima kasih telah mendaftar di program pelatihan kami
                            <?php endif; ?>
                        </p>

                        <!-- WhatsApp Info -->
                        <?php if (session()->has('whatsapp_url')): ?>
                        <div class="alert alert-success text-start" role="alert">
                            <h6 class="alert-heading fw-bold">
                                <i class="fab fa-whatsapp"></i> Lanjutkan ke WhatsApp
                            </h6>
                            <p class="mb-2">
                                Jendela WhatsApp akan terbuka secara otomatis. Jika tidak, silakan klik tombol di bawah:
                            </p>
                            <a href="<?= session('whatsapp_url') ?>" 
                               target="_blank" 
                               class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp"></i> Buka WhatsApp Admin
                            </a>
                        </div>
                        <?php endif; ?>

                        <!-- Info Box -->
                        <div class="alert alert-info text-start" role="alert">
                            <h6 class="alert-heading fw-bold">
                                <i class="fas fa-info-circle"></i> Langkah Selanjutnya:
                            </h6>
                            <ol class="mb-0 ps-3">
                                <li class="mb-2">Lanjutkan konfirmasi melalui WhatsApp admin lokasi Anda</li>
                                <li class="mb-2">Tim admin kami akan memverifikasi data pendaftaran Anda (maksimal 1x24 jam)</li>
                                <li class="mb-2">Setelah diverifikasi, Anda akan menerima informasi pembayaran via WhatsApp/email</li>
                                <li class="mb-2">Lakukan pembayaran sesuai instruksi yang diberikan</li>
                                <li>Setelah pembayaran dikonfirmasi, akun Anda akan diaktifkan</li>
                            </ol>
                        </div>

                        <!-- Contact Info -->
                        <div class="alert alert-light text-start border" role="alert">
                            <h6 class="fw-bold mb-2">
                                <i class="fas fa-question-circle text-primary"></i> Butuh Bantuan?
                            </h6>
                            <p class="mb-2 small">Jika Anda memiliki pertanyaan atau tidak menerima email konfirmasi dalam 24 jam, silakan hubungi kami:</p>
                            <ul class="list-unstyled mb-0 small">
                                <li><i class="fas fa-envelope text-primary"></i> Email: info@pendidikanjasmani.com</li>
                                <li><i class="fas fa-phone text-primary"></i> Telepon: (021) 1234-5678</li>
                                <li><i class="fab fa-whatsapp text-success"></i> WhatsApp: 08123456789</li>
                            </ul>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 mt-4">
                            <a href="<?= base_url() ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-home"></i> Kembali ke Beranda
                            </a>
                            <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-sign-in-alt"></i> Login (Setelah Verifikasi)
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Social Share -->
                <div class="card border-0 bg-light mt-4">
                    <div class="card-body text-center">
                        <p class="mb-3 small text-muted">Bagikan pengalaman Anda dengan teman:</p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= current_url() ?>" 
                               target="_blank" 
                               class="btn btn-primary btn-sm">
                                <i class="fab fa-facebook"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?text=Saya baru saja mendaftar di Program Pendidikan Jasmani!&url=<?= current_url() ?>" 
                               target="_blank" 
                               class="btn btn-info btn-sm text-white">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="https://api.whatsapp.com/send?text=Saya baru saja mendaftar di Program Pendidikan Jasmani! <?= current_url() ?>" 
                               target="_blank" 
                               class="btn btn-success btn-sm">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (session()->has('whatsapp_url')): ?>
<script>
// Auto-open WhatsApp in new tab after page loads
window.addEventListener('load', function() {
    setTimeout(function() {
        window.open('<?= session('whatsapp_url') ?>', '_blank');
    }, 500); // Delay 500ms to ensure page is fully loaded
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
/* Success Checkmark Animation */
.success-checkmark {
    width: 80px;
    height: 115px;
    margin: 0 auto;
}

.success-checkmark .check-icon {
    width: 80px;
    height: 80px;
    position: relative;
    border-radius: 50%;
    box-sizing: content-box;
    border: 4px solid #4CAF50;
}

.success-checkmark .check-icon::before {
    top: 3px;
    left: -2px;
    width: 30px;
    transform-origin: 100% 50%;
    border-radius: 100px 0 0 100px;
}

.success-checkmark .check-icon::after {
    top: 0;
    left: 30px;
    width: 60px;
    transform-origin: 0 50%;
    border-radius: 0 100px 100px 0;
    animation: rotate-circle 4.25s ease-in;
}

.success-checkmark .check-icon::before, .success-checkmark .check-icon::after {
    content: '';
    height: 100px;
    position: absolute;
    background: #FFFFFF;
    transform: rotate(-45deg);
}

.success-checkmark .check-icon .icon-line {
    height: 5px;
    background-color: #4CAF50;
    display: block;
    border-radius: 2px;
    position: absolute;
    z-index: 10;
}

.success-checkmark .check-icon .icon-line.line-tip {
    top: 46px;
    left: 14px;
    width: 25px;
    transform: rotate(45deg);
    animation: icon-line-tip 0.75s;
}

.success-checkmark .check-icon .icon-line.line-long {
    top: 38px;
    right: 8px;
    width: 47px;
    transform: rotate(-45deg);
    animation: icon-line-long 0.75s;
}

.success-checkmark .check-icon .icon-circle {
    top: -4px;
    left: -4px;
    z-index: 10;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    position: absolute;
    box-sizing: content-box;
    border: 4px solid rgba(76, 175, 80, .5);
}

.success-checkmark .check-icon .icon-fix {
    top: 8px;
    width: 5px;
    left: 26px;
    z-index: 1;
    height: 85px;
    position: absolute;
    transform: rotate(-45deg);
    background-color: #FFFFFF;
}

@keyframes rotate-circle {
    0% {
        transform: rotate(-45deg);
    }
    5% {
        transform: rotate(-45deg);
    }
    12% {
        transform: rotate(-405deg);
    }
    100% {
        transform: rotate(-405deg);
    }
}

@keyframes icon-line-tip {
    0% {
        width: 0;
        left: 1px;
        top: 19px;
    }
    54% {
        width: 0;
        left: 1px;
        top: 19px;
    }
    70% {
        width: 50px;
        left: -8px;
        top: 37px;
    }
    84% {
        width: 17px;
        left: 21px;
        top: 48px;
    }
    100% {
        width: 25px;
        left: 14px;
        top: 45px;
    }
}

@keyframes icon-line-long {
    0% {
        width: 0;
        right: 46px;
        top: 54px;
    }
    65% {
        width: 0;
        right: 46px;
        top: 54px;
    }
    84% {
        width: 55px;
        right: 0px;
        top: 35px;
    }
    100% {
        width: 47px;
        right: 8px;
        top: 38px;
    }
}
</style>
<?= $this->endSection() ?>
