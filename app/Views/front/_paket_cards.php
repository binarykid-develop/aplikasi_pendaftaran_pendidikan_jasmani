<?php if (!empty($paket)): ?>
    <?php foreach ($paket as $p): ?>
    <?php
        $lokasiKey = strtolower($p['lokasi'] ?? 'umum');
        $durasiLabel = ((int) ($p['durasi_bulan'] ?? 0) > 0) ? esc($p['durasi_bulan']) . ' bulan' : 'Sampai Tes';
        $hargaAsli = (float) ($p['harga'] ?? 0);
        $diskon = (float) ($p['diskon'] ?? 0);
        $hargaFinal = $diskon > 0 ? $hargaAsli - ($hargaAsli * $diskon / 100) : $hargaAsli;
        $isComingSoon = empty($p['tanggal_mulai'])
            || empty($p['tanggal_selesai'])
            || strtotime($p['tanggal_mulai']) > strtotime(date('Y-m-d'));
    ?>
    <div class="col-md-6 col-xl-4 paket-item" data-location="<?= esc($lokasiKey) ?>">
        <article class="home-card home-package-card<?= $isComingSoon ? ' home-package-card--soon' : '' ?>">
            <div class="home-package-card__top">
                <?php if (!empty($p['lokasi'])): ?>
                    <span class="home-location-badge">
                        <i class="fas fa-location-dot"></i>
                        <?= esc(ucwords(str_replace('_', ' ', $p['lokasi']))) ?>
                    </span>
                <?php endif; ?>
                <?php if ($isComingSoon): ?>
                    <span class="home-soon-badge"><i class="fas fa-hourglass-half"></i> Coming Soon</span>
                <?php elseif ($diskon > 0): ?>
                    <span class="home-discount-badge"><?= esc($diskon) ?>% OFF</span>
                <?php endif; ?>
            </div>

            <h3><?= esc($p['nama_paket']) ?></h3>
            <p class="home-package-card__desc"><?= esc($p['deskripsi'] ?? 'Program pelatihan jasmani dengan pendampingan instruktur.') ?></p>

            <div class="home-price">
                <?php if ($diskon > 0): ?>
                    <small>Rp <?= number_format($hargaAsli, 0, ',', '.') ?></small>
                <?php endif; ?>
                <strong>Rp <?= number_format($hargaFinal, 0, ',', '.') ?></strong>
                <span><?= $durasiLabel ?></span>
            </div>

            <ul class="home-package-list">
                <li><i class="fas fa-check"></i> Durasi <?= $durasiLabel ?></li>
                <li><i class="fas fa-check"></i> Akses login peserta</li>
                <li><i class="fas fa-check"></i> Monitoring transaksi dan paket</li>
            </ul>

            <?php if ($isComingSoon): ?>
                <button type="button" class="btn btn-home-outline w-100" disabled>
                    <i class="fas fa-hourglass-half"></i>
                    Segera Dibuka
                </button>
            <?php else: ?>
                <a href="<?= base_url('pendaftaran') ?>" class="btn btn-home-primary w-100">
                    <i class="fas fa-user-plus"></i>
                    Daftar Paket Ini
                </a>
            <?php endif; ?>
        </article>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12">
        <div class="home-empty-package">
            <i class="fas fa-circle-info"></i>
            Belum ada paket aktif untuk lokasi ini.
        </div>
    </div>
<?php endif; ?>
