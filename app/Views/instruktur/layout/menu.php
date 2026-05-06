<!-- sidebar menu area start -->
<div class="sidebar-menu">
    <div class="sidebar-header">
        <div class="logo">
            <a href="<?= base_url('instruktur/dashboard') ?>"><img src="<?= base_url('assets-front/images/logo-puslatjas.png') ?>" alt="Logo Puslat Jas" style="height: 40px; width: auto;"></a>
        </div>
    </div>
    <div class="main-menu">
        <div class="menu-inner">
            <nav>
                <ul class="metismenu" id="menu">
                    <li class="<?php if (isset($active) && $active == "dashboard") { echo "active"; } ?>">
                        <a href="<?= base_url('instruktur/dashboard') ?>" aria-expanded="true">
                            <i class="ti-home"></i><span>Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- Menu Adopsi Peserta -->
                    <li class="<?php if (isset($active) && in_array($active, ['adopsi_peserta', 'peserta_saya'])) { echo "active"; } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-user"></i><span>Adopsi Peserta</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if (isset($active) && $active == "adopsi_peserta") { echo "active"; } ?>">
                                <a href="<?= base_url('instruktur/adopsi-peserta') ?>">Peserta Tersedia</a>
                            </li>
                            <li class="<?php if (isset($active) && $active == "peserta_saya") { echo "active"; } ?>">
                                <a href="<?= base_url('instruktur/adopsi-peserta/peserta-saya') ?>">Peserta Saya</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Absensi -->
                    <li class="<?php if (isset($active) && in_array($active, ['absensi', 'absensi_input', 'absensi_rekap'])) { echo "active"; } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-check-box"></i><span>Absensi Harian</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if (isset($active) && $active == "absensi") { echo "active"; } ?>">
                                <a href="<?= base_url('instruktur/absensi') ?>">Daftar Kelas</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Penilaian -->
                    <li class="<?php if (isset($active) && in_array($active, ['penilaian', 'penilaian_input', 'penilaian_statistik'])) { echo "active"; } ?>">
                        <a href="javascript:void(0)" aria-expanded="true">
                            <i class="ti-clipboard"></i><span>Penilaian Bulanan</span>
                        </a>
                        <ul class="collapse">
                            <li class="<?php if (isset($active) && $active == "penilaian") { echo "active"; } ?>">
                                <a href="<?= base_url('instruktur/penilaian') ?>">Daftar Kelas</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu Profil -->
                    <li class="<?php if (isset($active) && $active == "profil") { echo "active"; } ?>">
                        <a href="<?= base_url('instruktur/profil') ?>" aria-expanded="true">
                            <i class="ti-user"></i><span>Profil Saya</span>
                        </a>
                    </li>

                    <!-- Menu Logout -->
                    <li>
                        <a href="<?= base_url('logout') ?>" aria-expanded="true" onclick="return confirm('Yakin ingin logout?')">
                            <i class="ti-power-off"></i><span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<!-- sidebar menu area end -->
