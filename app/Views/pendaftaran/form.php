<?= $this->extend('front/layout'); ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Pendaftaran Peserta Baru</h1>
        <p class="lead">Bergabunglah dengan program pelatihan kami</p>
    </div>
</section>

<!-- Registration Form Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Alert Messages -->
                <?php if (session()->has('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Error!</h5>
                        <ul class="mb-0">
                            <?php foreach (session('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?= session('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Registration Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                            <h3 class="fw-bold">Formulir Pendaftaran</h3>
                            <p class="text-muted">Lengkapi data diri Anda dengan benar</p>
                        </div>

                        <form action="<?= base_url('pendaftaran/submit') ?>" method="post" enctype="multipart/form-data"
                            id="registrationForm">
                            <?= csrf_field() ?>

                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg" id="nama_lengkap"
                                    name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    value="<?= old('email') ?>" required>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Email akan digunakan untuk login ke sistem
                                </small>
                            </div>

                            <!-- No Telepon -->
                            <div class="mb-3">
                                <label for="no_telepon" class="form-label">
                                    No. Telepon/WhatsApp <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg" id="no_telepon"
                                    name="no_telepon" value="<?= old('no_telepon') ?>" placeholder="08xxxxxxxxxx"
                                    required>
                            </div>

                            <!-- No Telepon Wali Murid -->
                            <div class="mb-3">
                                <label for="no_telepon_wali_murid" class="form-label">
                                    No. Telepon Wali Murid
                                </label>
                                <input type="text" class="form-control form-control-lg" id="no_telepon_wali_murid"
                                    name="no_telepon_wali_murid" value="<?= old('no_telepon_wali_murid') ?>"
                                    placeholder="08xxxxxxxxxx">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Isi jika peserta masih membutuhkan kontak wali/orang tua
                                </small>
                            </div>

                            <div class="row">
                                <!-- Tanggal Lahir -->
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">
                                        Tanggal Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control form-control-lg" id="tanggal_lahir"
                                        name="tanggal_lahir" value="<?= old('tanggal_lahir') ?>" required>
                                </div>

                                <!-- Jenis Kelamin -->
                                <div class="col-md-6 mb-3">
                                    <label for="jenis_kelamin" class="form-label">
                                        Jenis Kelamin <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg" id="jenis_kelamin" name="jenis_kelamin"
                                        required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" <?= old('jenis_kelamin') == 'L' ? 'selected' : '' ?>>Laki-laki
                                        </option>
                                        <option value="P" <?= old('jenis_kelamin') == 'P' ? 'selected' : '' ?>>Perempuan
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Lokasi -->
                            <div class="mb-3">
                                <label for="lokasi" class="form-label">
                                    Pilih Lokasi Pelatihan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg" id="lokasi" name="lokasi" required>
                                    <option value="">Pilih Lokasi</option>
                                    <option value="palembang" <?= old('lokasi') == 'palembang' ? 'selected' : '' ?>>
                                        Palembang</option>
                                    <option value="jambi" <?= old('lokasi') == 'jambi' ? 'selected' : '' ?>>Jambi</option>
                                    <option value="bengkulu" <?= old('lokasi') == 'bengkulu' ? 'selected' : '' ?>>Bengkulu
                                    </option>
                                    <option value="bangka_belitung" <?= old('lokasi') == 'bangka_belitung' ? 'selected' : '' ?>>Bangka Belitung</option>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fas fa-map-marker-alt"></i> Pilih lokasi pelatihan yang terdekat dengan
                                    Anda
                                </small>
                            </div>

                            <!-- Kontak Admin per Lokasi -->
                            <div class="alert alert-info" role="alert">
                                <h6 class="alert-heading fw-bold mb-2">
                                    <i class="fab fa-whatsapp"></i> Kontak Admin per Lokasi:
                                </h6>
                                <ul class="mb-0 small" style="list-style: none; padding-left: 0;">
                                    <li class="mb-1">📍 <strong>Palembang:</strong> +62 882 8658 2842</li>
                                    <li class="mb-1">📍 <strong>Bangka Belitung:</strong> +62 877-8806-5618</li>
                                    <li class="mb-1">📍 <strong>Jambi:</strong> +62 896-5733-5371</li>
                                    <li class="mb-1">📍 <strong>Bengkulu:</strong> +62 821-7979-3758</li>
                                </ul>
                                <hr class="my-2">
                                <small class="text-muted">Setelah mengisi form, Anda akan diarahkan ke WhatsApp admin
                                    lokasi yang dipilih</small>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-3">
                                <label for="alamat" class="form-label">
                                    Alamat Lengkap <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control form-control-lg" id="alamat" name="alamat" rows="3"
                                    required><?= old('alamat') ?></textarea>
                            </div>

                            <!-- Catatan Riwayat Penyakit -->
                            <div class="mb-3">
                                <label for="catatan_riwayat_penyakit" class="form-label">
                                    Catatan Riwayat Penyakit
                                </label>
                                <textarea class="form-control form-control-lg" id="catatan_riwayat_penyakit"
                                    name="catatan_riwayat_penyakit" rows="3"
                                    placeholder="Contoh: asma, cedera lutut, alergi, atau tulis tidak ada"><?= old('catatan_riwayat_penyakit') ?></textarea>
                                <small class="form-text text-muted">
                                    <i class="fas fa-notes-medical"></i> Informasi ini membantu admin dan instruktur menyesuaikan arahan latihan
                                </small>
                            </div>

                            <!-- Upload Foto -->
                            <div class="mb-4">
                                <label for="foto" class="form-label">
                                    Foto Profil <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control form-control-lg" id="foto" name="foto"
                                    accept="image/*" required>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Format: JPG, PNG. Maksimal 2MB
                                </small>
                                <div id="imagePreview" class="mt-3" style="display: none;">
                                    <img id="preview" src="" alt="Preview" class="img-thumbnail"
                                        style="max-width: 200px;">
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Terms and Conditions -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    Saya menyetujui <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#termsModal">syarat dan ketentuan</a> yang berlaku
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fab fa-whatsapp"></i> Lanjutkan ke WhatsApp Admin
                                </button>
                                <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="card border-0 bg-light mt-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-info-circle text-primary"></i> Informasi Penting
                        </h6>
                        <ul class="mb-0 small">
                            <li>Pastikan semua data yang diisi adalah data yang benar dan valid</li>
                            <li>Setelah mengisi form, Anda akan diarahkan ke WhatsApp admin lokasi yang dipilih</li>
                            <li>Lanjutkan proses pendaftaran dengan mengirim data melalui WhatsApp</li>
                            <li>Admin akan memverifikasi pendaftaran Anda dalam 1x24 jam</li>
                            <li>Setelah diverifikasi, Anda akan menerima informasi untuk melakukan pembayaran</li>
                            <li>Jika ada pertanyaan, silakan hubungi kami di halaman <a
                                    href="<?= base_url('front/kontak') ?>">Kontak</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Syarat dan Ketentuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6 class="fw-bold">1. Ketentuan Umum</h6>
                <p>Dengan melakukan pendaftaran, peserta dianggap telah membaca, memahami, dan menyetujui seluruh
                    aturan, ketentuan, serta kebijakan yang berlaku di lembaga pelatihan kami.</p>

                <h6 class="fw-bold">2. Data Pribadi</h6>
                <p>Seluruh data pribadi yang diberikan oleh peserta akan dijaga kerahasiaannya dan hanya digunakan untuk
                    keperluan administrasi, pelaksanaan pelatihan, serta komunikasi resmi terkait program pelatihan.</p>

                <h6 class="fw-bold">3. Pembayaran</h6>
                <p>Pembayaran dilakukan setelah pendaftaran peserta disetujui oleh admin. Informasi mengenai metode dan
                    detail pembayaran akan dikirimkan melalui WhatApps atau media komunikasi resmi lainnya.</p>

                <h6 class="fw-bold">4. Pembatalan</h6>
                <p>Biaya pendaftaran yang telah dibayarkan tidak dapat dikembalikan dengan alasan apa pun. Pembayaran
                    biaya pelatihan wajib dilakukan secara penuh dan tidak dapat dicicil.</p>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Preview image before upload
    document.getElementById('foto').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    document.getElementById('registrationForm').addEventListener('submit', function (e) {
        const foto = document.getElementById('foto').files[0];

        if (foto) {
            // Check file size (2MB = 2097152 bytes)
            if (foto.size > 2097152) {
                e.preventDefault();
                alert('Ukuran foto terlalu besar! Maksimal 2MB');
                return false;
            }

            // Check file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(foto.type)) {
                e.preventDefault();
                alert('Format foto tidak valid! Gunakan JPG atau PNG');
                return false;
            }
        }
    });
</script>
<?= $this->endSection() ?>
