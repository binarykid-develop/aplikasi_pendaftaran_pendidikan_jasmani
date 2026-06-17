<?= $this->extend('admin/layout/main_layout'); ?>

<?= $this->section('content') ?>
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Detail Peserta</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li><a href="<?= base_url('admin/peserta') ?>">Peserta</a></li>
                    <li><span>Detail</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            <div class="user-profile pull-right">
                <img class="avatar user-thumb" src="<?= base_url(); ?>assets-admin/images/author/avatar.png" alt="avatar">
                <h4 class="user-name dropdown-toggle" data-toggle="dropdown"><?= session()->get('nama') ?> <i class="fa fa-angle-down"></i></h4>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="<?= base_url('admin/profil') ?>">Profil</a>
                    <a class="dropdown-item logout-link" href="#">Keluar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <?php if (!empty($peserta['foto'])): ?>
                                <img src="<?= base_url('uploads/pendaftaran/' . $peserta['foto']) ?>"
                                     alt="Foto Peserta" class="img-fluid rounded" style="max-height: 300px;">
                            <?php else: ?>
                                <img src="<?= base_url('assets-admin/images/author/avatar.png') ?>"
                                     alt="No Photo" class="img-fluid rounded" style="max-height: 300px;">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="180"><strong>Nama Lengkap</strong></td>
                                    <td>: <?= esc($peserta['nama_lengkap']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Username</strong></td>
                                    <td>: <?= esc($peserta['username']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>: <?= esc($peserta['email']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon</strong></td>
                                    <td>: <?= esc($peserta['no_telepon']) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon Wali</strong></td>
                                    <td>: <?= esc($peserta['no_telepon_wali_murid'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Lahir</strong></td>
                                    <td>: <?= !empty($peserta['tanggal_lahir']) ? date('d F Y', strtotime($peserta['tanggal_lahir'])) : '-' ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin</strong></td>
                                    <td>: <?= ($peserta['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($peserta['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Lokasi</strong></td>
                                    <td>: <?= esc($peserta['lokasi'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td>: <?= !empty($peserta['alamat']) ? nl2br(esc($peserta['alamat'])) : '-' ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Riwayat Penyakit</strong></td>
                                    <td>: <?= !empty($peserta['catatan_riwayat_penyakit']) ? nl2br(esc($peserta['catatan_riwayat_penyakit'])) : '-' ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>: <?= ($peserta['status'] ?? '') === 'aktif' ? 'Aktif' : 'Nonaktif' ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Terdaftar</strong></td>
                                    <td>: <?= !empty($peserta['created_at']) ? date('d F Y H:i', strtotime($peserta['created_at'])) . ' WIB' : '-' ?></td>
                                </tr>
                            </table>
                            <a href="<?= base_url('admin/peserta') ?>" class="btn btn-secondary mt-2">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
