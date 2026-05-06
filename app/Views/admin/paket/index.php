<?= $this->extend('admin/layout/main_layout'); ?>
<!-- MAIN CONTENT -->
<?= $this->section('content') ?>
<!-- Content Wrapper. Contains page content -->
<!-- page title area start -->
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Data Paket Pelatihan</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li><span>Paket Pelatihan</span></li>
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
<!-- page title area end -->
<div class="main-content-inner">
    <div class="row">
        <div class="col-12">
            <div class="card" id="viewData">
                    <div class="card-header">
                        <h4 class="card-title">Data Paket Pelatihan</h4>
                        <button type="button" class="btn btn-primary btn-sm" id="btnTambahData"><i class="fa fa-plus"></i> Tambah Data</button>
                    </div>
                    <div class="card-body">
                        <!-- Filter Section -->
                        <div class="row mb-4" style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #dee2e6;">
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label for="filterLokasi"><i class="fa fa-map-marker"></i> Filter Lokasi:</label>
                                    <select id="filterLokasi" class="form-control">
                                        <option value="">-- Semua Lokasi --</option>
                                        <?php if (!empty($lokasi_list)): ?>
                                            <?php foreach ($lokasi_list as $lok): ?>
                                                <?php if (!empty($lok['lokasi'])): ?>
                                                    <option value="<?= esc($lok['lokasi']) ?>">
                                                        <?= esc(strtoupper($lok['lokasi'])) ?>
                                                    </option>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label for="filterStatus"><i class="fa fa-toggle-on"></i> Filter Status:</label>
                                    <select id="filterStatus" class="form-control">
                                        <option value="">-- Semua Status --</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="tidak_aktif">Non-Aktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="button" id="btnResetFilter" class="btn btn-secondary btn-sm">
                                            <i class="fa fa-refresh"></i> Reset Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table id="tablePaket" class="display" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Paket</th>
                                        <th>Lokasi</th>
                                        <th>Harga</th>
                                        <th>Voucher</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card d-none" id="formData"></div>
            </div>
        </div>
    </div>
</div>
<!-- main content area end -->
<?= $this->endSection() ?>
