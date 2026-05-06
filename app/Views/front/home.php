<?= $this->extend('front/layout'); ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Selamat Datang di</h1>
                <h2 class="display-5 mb-4">Aplikasi Pendaftaran Pendidikan Jasmani</h2>
                <p class="lead mb-4">
                    Bergabunglah dengan program pelatihan pendidikan jasmani terbaik untuk meningkatkan kesehatan, kebugaran, dan kualitas hidup Anda.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= base_url('pendaftaran') ?>" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="<?= base_url('front/kontak') ?>" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-info-circle"></i> Info Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-running" style="font-size: 15rem; opacity: 0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Dapatkan pengalaman pelatihan terbaik dengan fasilitas dan instruktur profesional</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="icon-box bg-primary text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-tie fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Instruktur Profesional</h5>
                        <p class="text-muted">
                            Dipandu oleh instruktur berpengalaman dan bersertifikat internasional yang siap membimbing Anda.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="icon-box bg-success text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-dumbbell fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Fasilitas Lengkap</h5>
                        <p class="text-muted">
                            Peralatan modern dan fasilitas yang nyaman untuk mendukung pelatihan Anda.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="icon-box bg-warning text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-certificate fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Sertifikat Resmi</h5>
                        <p class="text-muted">
                            Dapatkan sertifikat resmi setelah menyelesaikan program pelatihan.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="icon-box bg-info text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Jadwal Fleksibel</h5>
                        <p class="text-muted">
                            Pilih jadwal yang sesuai dengan aktivitas Anda, tersedia kelas pagi, siang, dan sore.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="icon-box bg-danger text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Kelas Berkualitas</h5>
                        <p class="text-muted">
                            Kelas dengan jumlah peserta terbatas untuk memastikan perhatian maksimal dari instruktur.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="icon-box bg-secondary text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Harga Terjangkau</h5>
                        <p class="text-muted">
                            Berbagai pilihan paket dengan harga yang kompetitif dan terjangkau.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Packages Section -->
<?php if (!empty($paket)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">Paket Pelatihan</h2>
            <p class="text-muted">Pilih paket yang sesuai dengan kebutuhan dan target Anda</p>
        </div>

        <?php
            $lokasiList = [];
            foreach ($paket as $p) {
                $lok = strtolower($p['lokasi'] ?? '');
                if ($lok !== '') {
                    $lokasiList[$lok] = ucwords(str_replace('_', ' ', $lok));
                }
            }
        ?>

        <?php if (!empty($lokasiList)): ?>
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" id="paketFilter">
            <button type="button" class="btn btn-outline-primary btn-sm active" data-filter="all">Semua</button>
            <?php foreach ($lokasiList as $lokKey => $lokLabel): ?>
                <button type="button" class="btn btn-outline-primary btn-sm" data-filter="<?= esc($lokKey) ?>">
                    <?= esc($lokLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="row g-4" id="paketList">
            <?php foreach ($paket as $p): ?>
            <?php $lokasiKey = strtolower($p['lokasi'] ?? 'umum'); ?>
            <div class="col-md-6 col-lg-4 paket-item" data-location="<?= esc($lokasiKey) ?>">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-primary mb-2"><?= esc($p['nama_paket']) ?></h3>
                            <div class="h2 fw-bold text-dark mb-0">
                                Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                            </div>
                            <?php $durasiLabel = ((int) ($p['durasi_bulan'] ?? 0) > 0) ? esc($p['durasi_bulan']) . ' bulan' : 'Sampai Tes'; ?>
                            <small class="text-muted">per <?= $durasiLabel ?></small>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-muted"><?= esc($p['deskripsi']) ?></p>
                        </div>

                        <?php if (!empty($p['lokasi'])): ?>
                        <div class="mb-3 text-center">
                            <span class="badge bg-info text-dark">
                                <?= esc(ucwords(str_replace('_', ' ', $p['lokasi']))) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Durasi: <?= $durasiLabel ?>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Instruktur profesional
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Sertifikat resmi
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Fasilitas lengkap
                            </li>
                        </ul>
                        
                        <div class="d-grid">
                            <a href="<?= base_url('pendaftaran') ?>" class="btn btn-primary">
                                <i class="fas fa-shopping-cart"></i> Daftar Paket Ini
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($pager)): ?>
        <div class="d-flex justify-content-center mt-4">
            <?= $pager->links('paket', 'bootstrap_full') ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($paket)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterWrap = document.getElementById('paketFilter');
    const items = document.querySelectorAll('.paket-item');

    if (!filterWrap) return;

    filterWrap.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-filter]');
        if (!btn) return;

        const filter = btn.getAttribute('data-filter');

        filterWrap.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        items.forEach(item => {
            const lokasi = item.getAttribute('data-location');
            const isMatch = filter === 'all' || lokasi === filter;
            item.classList.toggle('d-none', !isMatch);
        });
    });
});
</script>
<?php endif; ?>

<!-- Stats Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-3 col-6">
                <div class="stats-item">
                    <h2 class="display-4 fw-bold mb-2">500+</h2>
                    <p class="mb-0">Peserta Aktif</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-item">
                    <h2 class="display-4 fw-bold mb-2">50+</h2>
                    <p class="mb-0">Instruktur</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-item">
                    <h2 class="display-4 fw-bold mb-2">10+</h2>
                    <p class="mb-0">Program</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-item">
                    <h2 class="display-4 fw-bold mb-2">5+</h2>
                    <p class="mb-0">Tahun Pengalaman</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">Cara Mendaftar</h2>
            <p class="text-muted">Proses pendaftaran yang mudah dan cepat</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                        1
                    </div>
                    <h5 class="fw-bold mb-2">Daftar Online</h5>
                    <p class="text-muted">Isi formulir pendaftaran secara online dengan lengkap</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                        2
                    </div>
                    <h5 class="fw-bold mb-2">Verifikasi</h5>
                    <p class="text-muted">Tim kami akan memverifikasi data pendaftaran Anda</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                        3
                    </div>
                    <h5 class="fw-bold mb-2">Pembayaran</h5>
                    <p class="text-muted">Lakukan pembayaran sesuai paket yang dipilih</p>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                        4
                    </div>
                    <h5 class="fw-bold mb-2">Mulai Latihan</h5>
                    <p class="text-muted">Akun Anda aktif dan siap untuk memulai pelatihan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 text-white mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Siap Memulai Perjalanan Kebugaran Anda?</h2>
                <p class="lead mb-0">Daftar sekarang dan dapatkan konsultasi gratis dengan instruktur kami!</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= base_url('pendaftaran') ?>" class="btn btn-light btn-lg px-5">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
