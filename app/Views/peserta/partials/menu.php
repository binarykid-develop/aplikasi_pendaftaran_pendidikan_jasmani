<?php $active = $active ?? ''; ?>

<li class="<?= $active === 'dashboard' ? 'active' : '' ?>">
    <a href="<?= base_url('peserta/dashboard') ?>" aria-expanded="true">
        <i class="ti-home"></i><span>Dashboard</span>
    </a>
</li>
<li class="<?= $active === 'paket' ? 'active' : '' ?>">
    <a href="<?= base_url('peserta/paket') ?>" aria-expanded="true">
        <i class="fa fa-shopping-cart"></i><span>Pilih Paket</span>
    </a>
</li>
<li class="<?= $active === 'transaksi' ? 'active' : '' ?>">
    <a href="<?= base_url('peserta/transaksi') ?>" aria-expanded="true">
        <i class="ti-receipt"></i><span>Transaksi Saya</span>
    </a>
</li>
<li class="<?= $active === 'absensi' ? 'active' : '' ?>">
    <a href="<?= base_url('peserta/absensi') ?>" aria-expanded="true">
        <i class="fa fa-calendar-check-o"></i><span>Rekap Absensi</span>
    </a>
</li>
<li class="<?= $active === 'penilaian' ? 'active' : '' ?>">
    <a href="<?= base_url('peserta/penilaian') ?>" aria-expanded="true">
        <i class="fa fa-line-chart"></i><span>Penilaian Bulanan</span>
    </a>
</li>
<li class="<?= $active === 'profil' ? 'active' : '' ?>">
    <a href="<?= base_url('peserta/profil') ?>" aria-expanded="true">
        <i class="ti-user"></i><span>Profil Saya</span>
    </a>
</li>
<li>
    <a href="<?= base_url('peserta/logout') ?>" aria-expanded="true">
        <i class="ti-power-off"></i><span>Keluar</span>
    </a>
</li>
