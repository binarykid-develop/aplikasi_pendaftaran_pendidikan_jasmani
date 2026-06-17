<?= $this->extend('front/layout'); ?>

<?= $this->section('content') ?>

<?php
    $heroImage = base_url('assets-front/images/bg-slider.png');
    $heroSlides = [
        [
            'eyebrow' => 'Est. 2019',
            'eyebrow_icon' => 'fa-bolt',
            'title' => 'Selamat Datang',
            'lead' => 'Pusat Latihan Jasmani (PUSLATJAS)  Bimbingan program Latihan* Jasmani untuk persiapan tes : Akedemi kepolisian, Akademi militer, Kedinasan, Bintara TNI/Polri, Tamtama TNI/Polri.',
            'primary_text' => 'Daftar Sekarang',
            'primary_icon' => 'fa-user-plus',
            'primary_url' => base_url('pendaftaran'),
            'secondary_text' => 'Lihat Paket',
            'secondary_icon' => 'fa-list-check',
            'secondary_url' => '#paket',
            'proof' => [
                ['value' => '4', 'label' => 'Lokasi latihan'],
                ['value' => 'Online', 'label' => 'Pendaftaran peserta'],
                ['value' => 'Admin', 'label' => 'Verifikasi cabang'],
            ],
        ],
        [
            'eyebrow' => 'Latihan Terarah',
            'eyebrow_icon' => 'fa-stopwatch',
            'title' => 'Program Jasmani Terukur',
            'lead' => 'Peserta mendapatkan alur latihan yang lebih rapi melalui pemilihan lokasi, paket aktif, dan pendampingan instruktur sesuai cabang.',
            'primary_text' => 'Pilih Lokasi',
            'primary_icon' => 'fa-location-dot',
            'primary_url' => base_url('pendaftaran'),
            'secondary_text' => 'Cara Daftar',
            'secondary_icon' => 'fa-clipboard-check',
            'secondary_url' => '#alur',
            'proof' => [
                ['value' => 'Paket', 'label' => 'Aktif per lokasi'],
                ['value' => 'Jadwal', 'label' => 'Latihan tersusun'],
                ['value' => 'Akun', 'label' => 'Peserta online'],
            ],
        ],
        [
            'eyebrow' => 'Siap Mulai',
            'eyebrow_icon' => 'fa-trophy',
            'title' => 'Daftar Cepat, Latihan Lebih Fokus',
            'lead' => 'Isi data secara online, tunggu verifikasi admin, lalu gunakan akun peserta untuk memilih paket dan memulai proses latihan.',
            'primary_text' => 'Mulai Pendaftaran',
            'primary_icon' => 'fa-file-signature',
            'primary_url' => base_url('pendaftaran'),
            'secondary_text' => 'Hubungi Admin',
            'secondary_icon' => 'fa-headset',
            'secondary_url' => base_url('front/kontak'),
            'proof' => [
                ['value' => 'WA', 'label' => 'Admin cabang'],
                ['value' => 'Login', 'label' => 'Akses peserta'],
                ['value' => 'Paket', 'label' => 'Pembayaran terdata'],
            ],
        ],
    ];
    $locations = [
        ['name' => 'Palembang', 'slug' => 'palembang'],
        ['name' => 'Jambi', 'slug' => 'jambi'],
        ['name' => 'Bengkulu', 'slug' => 'bengkulu'],
        ['name' => 'Bangka Belitung', 'slug' => 'bangka_belitung'],
    ];
    $programHighlights = [
        [
            'icon' => 'fa-user-shield',
            'title' => 'Pendampingan Terarah',
            'text' => 'Latihan dipandu instruktur dengan target, progres, dan kontrol kehadiran yang jelas.'
        ],
        [
            'icon' => 'fa-location-dot',
            'title' => 'Lokasi Cabang',
            'text' => 'Pilih lokasi latihan terdekat agar jadwal, paket, dan admin cabang langsung sesuai.'
        ],
        [
            'icon' => 'fa-clipboard-check',
            'title' => 'Pendaftaran Online',
            'text' => 'Data peserta, verifikasi admin, akun login, dan paket latihan dikelola dalam satu sistem.'
        ],
    ];
    $steps = [
        ['icon' => 'fa-file-signature', 'title' => 'Isi Data', 'text' => 'Lengkapi formulir dan pilih lokasi latihan.'],
        ['icon' => 'fa-user-check', 'title' => 'Diverifikasi', 'text' => 'Admin cabang memeriksa data pendaftaran.'],
        ['icon' => 'fa-id-card', 'title' => 'Akun Aktif', 'text' => 'Peserta menerima akses login dan memilih paket.'],
        ['icon' => 'fa-person-running', 'title' => 'Mulai Latihan', 'text' => 'Latihan berjalan sesuai lokasi dan jadwal.'],
    ];
    $selectedLokasi = $selected_lokasi ?? '';
    $lokasiList = $lokasi_list ?? [];
    $homeUrl = base_url('/');
?>

<section id="homeHeroSlider" class="home-hero carousel slide" data-bs-ride="carousel" data-bs-interval="5500">
    <div class="carousel-indicators home-hero__indicators">
        <?php foreach ($heroSlides as $index => $slide): ?>
            <button
                type="button"
                data-bs-target="#homeHeroSlider"
                data-bs-slide-to="<?= $index ?>"
                class="<?= $index === 0 ? 'active' : '' ?>"
                aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                aria-label="Slide <?= $index + 1 ?>">
            </button>
        <?php endforeach; ?>
    </div>

    <div class="carousel-inner">
        <?php foreach ($heroSlides as $index => $slide): ?>
        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <div class="home-hero__slide" style="--hero-image: url('<?= $heroImage ?>');">
                <div class="container home-hero__inner">
                    <div class="home-hero__copy">
                        <span class="home-eyebrow">
                            <i class="fas <?= esc($slide['eyebrow_icon']) ?>"></i>
                            <?= esc($slide['eyebrow']) ?>
                        </span>
                        <h1><?= esc($slide['title']) ?></h1>
                        <p class="home-hero__lead"><?= esc($slide['lead']) ?></p>
                        <div class="home-hero__actions">
                            <a href="<?= esc($slide['primary_url']) ?>" class="btn btn-home-primary btn-lg">
                                <i class="fas <?= esc($slide['primary_icon']) ?>"></i>
                                <?= esc($slide['primary_text']) ?>
                            </a>
                            <a href="<?= esc($slide['secondary_url']) ?>" class="btn btn-home-outline btn-lg">
                                <i class="fas <?= esc($slide['secondary_icon']) ?>"></i>
                                <?= esc($slide['secondary_text']) ?>
                            </a>
                        </div>
                    </div>

                    <div class="home-hero__proof" aria-label="Ringkasan layanan">
                        <?php foreach ($slide['proof'] as $proof): ?>
                            <div>
                                <strong><?= esc($proof['value']) ?></strong>
                                <span><?= esc($proof['label']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <button class="carousel-control-prev home-hero__control home-hero__control--prev" type="button" data-bs-target="#homeHeroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next home-hero__control home-hero__control--next" type="button" data-bs-target="#homeHeroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Berikutnya</span>
    </button>
</section>

<section class="home-location-strip" aria-label="Lokasi pelatihan">
    <div class="container">
        <div class="home-location-strip__inner">
            <span class="home-location-strip__label">Lokasi tersedia</span>
            <div class="home-location-list">
                <?php foreach ($locations as $location): ?>
                    <a href="<?= $homeUrl . '?lokasi=' . rawurlencode($location['slug']) ?>#paket" class="home-location-chip">
                        <i class="fas fa-map-marker-alt"></i>
                        <?= esc($location['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <div class="home-section-head">
            <span class="home-section-kicker">Program</span>
            <h2>Pelatihan yang rapi dari pendaftaran sampai latihan</h2>
            <p>Calon peserta tidak hanya mengisi formulir. Sistem menghubungkan lokasi, admin, akun peserta, dan paket latihan dalam alur yang lebih tertata.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($programHighlights as $item): ?>
            <div class="col-md-4">
                <article class="home-card home-feature-card">
                    <div class="home-icon">
                        <i class="fas <?= esc($item['icon']) ?>"></i>
                    </div>
                    <h3><?= esc($item['title']) ?></h3>
                    <p><?= esc($item['text']) ?></p>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($paket) || !empty($lokasiList)): ?>
<section class="home-section home-section--muted" id="paket">
    <div class="container">
        <div class="home-section-head home-section-head--split">
            <div>
                <span class="home-section-kicker">Paket Aktif</span>
                <h2>Pilih paket sesuai lokasi dan target latihan</h2>
            </div>
            <p>Paket yang tampil adalah paket aktif saat ini. Gunakan filter lokasi untuk mempercepat pilihan.</p>
        </div>

        <?php if (!empty($lokasiList)): ?>
        <div class="home-filter" id="paketFilter" data-home-url="<?= esc($homeUrl, 'attr') ?>" data-filter-url="<?= esc(base_url('paket-filter'), 'attr') ?>">
            <a href="<?= $homeUrl ?>#paket" class="home-filter__button <?= $selectedLokasi === '' ? 'active' : '' ?>" data-lokasi="">Semua</a>
            <?php foreach ($lokasiList as $lokKey => $lokLabel): ?>
                <a href="<?= $homeUrl . '?lokasi=' . rawurlencode($lokKey) ?>#paket" class="home-filter__button <?= $selectedLokasi === $lokKey ? 'active' : '' ?>" data-lokasi="<?= esc($lokKey, 'attr') ?>">
                    <?= esc($lokLabel) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="home-filter-summary" id="paketFilterSummary" style="<?= $selectedLokasi === '' ? 'display:none;' : '' ?>">
            <i class="fas fa-filter"></i>
            Menampilkan paket lokasi <strong id="paketFilterLabel"><?= esc($lokasiList[$selectedLokasi] ?? ucwords(str_replace('_', ' ', $selectedLokasi))) ?></strong>.
            <a href="<?= $homeUrl ?>#paket" data-lokasi="">Reset filter</a>
        </div>

        <div class="row g-4" id="paketList">
            <?php if ($selectedLokasi !== ''): ?>
                <?= view('front/_paket_cards', ['paket' => $paket]) ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="home-empty-package" id="paketPlaceholder">
                        <i class="fas fa-hand-pointer"></i>
                        Silakan pilih lokasi kota terlebih dahulu untuk menampilkan paket.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($pager) && $selectedLokasi !== ''): ?>
        <div class="d-flex justify-content-center mt-4" id="paketPager">
            <?= $pager->links('paket', 'bootstrap_full') ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<section class="home-section" id="alur">
    <div class="container">
        <div class="home-section-head">
            <span class="home-section-kicker">Alur Pendaftaran</span>
            <h2>Empat langkah sederhana menuju program latihan</h2>
            <p>Alur dibuat singkat agar calon peserta bisa mendaftar, diverifikasi, lalu masuk ke paket latihan tanpa proses manual yang berulang.</p>
        </div>

        <div class="home-steps">
            <?php foreach ($steps as $index => $step): ?>
            <article class="home-step">
                <span class="home-step__number"><?= $index + 1 ?></span>
                <div class="home-step__icon">
                    <i class="fas <?= esc($step['icon']) ?>"></i>
                </div>
                <h3><?= esc($step['title']) ?></h3>
                <p><?= esc($step['text']) ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="home-cta">
    <div class="container">
        <div class="home-cta__inner">
            <div>
                <span class="home-section-kicker">Siap Bergabung</span>
                <h2>Mulai pendaftaran dan pilih lokasi latihan terdekat.</h2>
            </div>
            <div class="home-cta__actions">
                <a href="<?= base_url('pendaftaran') ?>" class="btn btn-home-primary btn-lg">
                    <i class="fas fa-user-plus"></i>
                    Daftar Sekarang
                </a>
                <a href="<?= base_url('front/kontak') ?>" class="btn btn-home-light btn-lg">
                    <i class="fas fa-headset"></i>
                    Hubungi Admin
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var filter = document.getElementById('paketFilter');
    if (!filter) {
        return;
    }

    var list = document.getElementById('paketList');
    var summary = document.getElementById('paketFilterSummary');
    var summaryLabel = document.getElementById('paketFilterLabel');
    var pager = document.getElementById('paketPager');
    var homeUrl = filter.getAttribute('data-home-url');
    var filterUrl = filter.getAttribute('data-filter-url');

    var placeholderHtml = '<div class="col-12">' +
        '<div class="home-empty-package" id="paketPlaceholder">' +
        '<i class="fas fa-hand-pointer"></i> Silakan pilih lokasi kota terlebih dahulu untuk menampilkan paket.' +
        '</div></div>';

    function setActive(lokasi) {
        filter.querySelectorAll('.home-filter__button').forEach(function (btn) {
            btn.classList.toggle('active', (btn.getAttribute('data-lokasi') || '') === lokasi);
        });
    }

    function showPlaceholder() {
        if (list) {
            list.innerHTML = placeholderHtml;
            list.classList.remove('is-loading');
        }
        if (summary) {
            summary.style.display = 'none';
        }
        if (pager) {
            pager.style.display = 'none';
        }
        setActive('');
        window.history.replaceState({ lokasi: '' }, '', homeUrl + '#paket');
    }

    function render(lokasi) {
        if (lokasi === '') {
            showPlaceholder();
            return;
        }

        if (list) {
            list.classList.add('is-loading');
        }

        var url = filterUrl + '?lokasi=' + encodeURIComponent(lokasi);

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (list) {
                    list.innerHTML = data.html;
                    list.classList.remove('is-loading');
                }
                if (summary) {
                    summary.style.display = '';
                }
                if (summaryLabel) {
                    summaryLabel.textContent = data.label || '';
                }
                if (pager) {
                    pager.style.display = 'none';
                }
                setActive(lokasi);

                window.history.replaceState({ lokasi: lokasi }, '', homeUrl + '?lokasi=' + encodeURIComponent(lokasi) + '#paket');
            })
            .catch(function () {
                if (list) {
                    list.classList.remove('is-loading');
                }
            });
    }

    function handleClick(e) {
        var trigger = e.target.closest('[data-lokasi]');
        if (!trigger) {
            return;
        }
        e.preventDefault();
        render(trigger.getAttribute('data-lokasi') || '');
    }

    filter.addEventListener('click', handleClick);
    if (summary) {
        summary.addEventListener('click', handleClick);
    }
})();
</script>
<?= $this->endSection() ?>
