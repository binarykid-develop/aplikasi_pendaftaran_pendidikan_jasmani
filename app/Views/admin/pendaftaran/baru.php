<?= $this->extend('admin/layout/main_layout'); ?>
<?= $this->section('content') ?>
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Pendaftar Baru</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li><span>Verifikasi Pendaftaran</span></li>
                    <li><span>Pendaftar Baru</span></li>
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
        <div class="col-12 mt-5">
            <div class="card" id="viewData">
                <div class="card-body">
                    <h4 class="header-title mb-3"><i class="fa fa-users"></i> Daftar Pendaftar Baru (Menunggu Verifikasi)</h4>
                    <div class="data-tables">
                        <?= form_open() ?>
                        <table id="viewTable" class="table table-bordered table-striped">
                            <thead class="text-capitalize">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th class="text-center">Peserta</th>
                                    <th class="text-center">Kontak</th>
                                    <th class="text-center" style="width: 150px;">Tgl Daftar</th>
                                    <th class="text-center" style="width: 200px;">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
            <div id='formData' class='card d-none'></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


