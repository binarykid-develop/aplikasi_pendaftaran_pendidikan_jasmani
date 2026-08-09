<!-- sidebar menu area start -->
<div class="sidebar-menu">
    <div class="sidebar-header">
        <div class="logo">
            <a href="javascript:void(0)"><img src="<?= base_url('assets-front/images/logo-puslatjas.png') ?>"
                    alt="Logo Puslat Jas" style="height: 40px; width: auto;"></a>
        </div>
    </div>
    <div class="main-menu">
        <div class="menu-inner">
            <nav>
                <ul class="metismenu" id="menu">
                    <li class="<?php if ($active == "dashboard") {
                        echo "active";
                    } ?>">
                        <a href="<?= base_url('admin/dashboard') ?>" aria-expanded="true">
                            <i class="ti-home"></i><span>Dashboard</span>
                        </a>
                    </li>

                    <!-- Menu Verifikasi Pendaftaran -->
                    <li class="<?php if (in_array($active, ['pendaftaran', 'pendaftaran_baru', 'pendaftaran_disetujui', 'pendaftaran_ditolak'])) {
                        echo "active";
                    } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-clipboard"></i><span>Verifikasi Pendaftaran</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if ($active == "pendaftaran_baru") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/pendaftaran/baru') ?>">Pendaftar Baru</a>
                            </li>
                            <li class="<?php if ($active == "pendaftaran_disetujui") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/pendaftaran/disetujui') ?>">Sudah Disetujui</a>
                            </li>
                            <li class="<?php if ($active == "pendaftaran_ditolak") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/pendaftaran/ditolak') ?>">Ditolak</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Data Master -->
                    <li class="<?php if (in_array($active, ['peserta', 'paket', 'instruktur', 'galeri', 'jadwal'])) {
                        echo "active";
                    } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="fa fa-database"></i><span>Data Master</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if ($active == "peserta") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/peserta') ?>">Data Peserta Aktif</a>
                            </li>
                            <li class="<?php if ($active == "paket") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/paket') ?>">Paket Pelatihan</a>
                            </li>
                            <li class="<?php if ($active == "instruktur") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/instruktur') ?>">Data Instruktur</a>
                            </li>
                            <li class="<?php if ($active == "jadwal") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/jadwal') ?>">Jadwal Pelatihan</a>
                            </li>
                            <li class="<?php if ($active == "galeri") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/galeri') ?>">Galeri Foto</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Transaksi -->
                    <li class="<?php if (in_array($active, ['transaksi', 'pembayaran_pending', 'pembayaran_lunas'])) {
                        echo "active";
                    } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-receipt"></i><span>Transaksi Pembayaran</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if ($active == "pembayaran_pending") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/transaksi/pending') ?>">Menunggu Verifikasi</a>
                            </li>
                            <li class="<?php if ($active == "pembayaran_lunas") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/transaksi/lunas') ?>">Sudah Lunas</a>
                            </li>
                            <li class="<?php if ($active == "transaksi_semua") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/transaksi/semua') ?>">Semua Transaksi</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Validasi Penilaian -->
                    <li class="<?php if (in_array($active, ['penilaian_draft', 'penilaian_final'])) {
                        echo "active";
                    } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-check-box"></i><span>Validasi Penilaian</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if ($active == "penilaian_draft") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/penilaian') ?>">Menunggu Finalisasi</a>
                            </li>
                            <li class="<?php if ($active == "penilaian_final") {
                                echo "active";
                            } ?>">
                                <a href="<?= base_url('admin/penilaian/final') ?>">Sudah Final</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Laporan -->
                    <li class="<?php if ($active == "laporan") {
                        echo "active";
                    } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-archive"></i><span>Laporan</span>
                        </a>
                        <ul class="collapse">
                            <li><a href="<?= base_url('admin/laporan/absensi') ?>">Laporan Absensi</a></li>
                            <li><a href="<?= base_url('admin/laporan/pendaftaran') ?>">Laporan Pendaftaran</a></li>
                            <li><a href="<?= base_url('admin/laporan/peserta') ?>">Laporan Peserta</a></li>
                            <li><a href="<?= base_url('admin/laporan/pembayaran') ?>">Laporan Pembayaran</a></li>
                        </ul>
                    </li>

                    <hr>

                    <!-- Menu Pengaturan -->
                    <li class="<?php if (in_array($active, ['profil', 'pengguna'])) {
                        echo "active";
                    } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-settings"></i><span>Pengaturan</span>
                        </a>
                        <ul class="collapse">
                            <?php if (bisa_kelola_admin()): ?>
                                <li class="<?php if ($active == "pengguna") {
                                    echo "active";
                                } ?>">
                                    <a href="<?= base_url('admin/pengguna') ?>">Kelola Admin</a>
                                </li>
                            <?php endif; ?>
                            <li><a href="<?= base_url('admin/profil') ?>">Profil</a></li>
                            <li><a href="#" id="logoutBtn" class="logout-link">Keluar</a></li>
                        </ul>
                    </li>

                    <!-- Menu Informasi -->
                    <li class="<?php if ($active == "informasi") {
                        echo "active";
                    } ?>">
                        <a href="<?= base_url('admin/informasi') ?>" aria-expanded="true">
                            <i class="fa fa-newspaper-o"></i><span>Informasi</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<!-- sidebar menu area end -->