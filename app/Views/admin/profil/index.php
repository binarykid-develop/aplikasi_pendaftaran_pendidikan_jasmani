<?= $this->extend('admin/layout/main_layout'); ?>
<!-- MAIN CONTENT -->
<?= $this->section('content') ?>
<!-- page title area start -->
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Profil</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li><span>Profil</span></li>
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
        <div class="col-lg-12 mt-5">
            <div class="card">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#profil" role="tab">
                                <i class="fa fa-user"></i> Data Profil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#password" role="tab">
                                <i class="fa fa-lock"></i> Ubah Password
                            </a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content">
                        <!-- Tab Profil -->
                        <div class="tab-pane active" id="profil" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-4 text-center">
                                    <div class="profile-photo mb-3">
                                        <?php if (!empty($user['foto_profil'])): ?>
                                            <img id="preview-foto" src="<?= base_url('assets-admin/foto-profil/' . $user['foto_profil']) ?>" alt="Foto Profil" class="img-thumbnail" style="max-width: 250px; max-height: 250px; object-fit: cover;">
                                        <?php else: ?>
                                            <img id="preview-foto" src="<?= base_url('assets-admin/images/author/avatar.png') ?>" alt="Foto Profil" class="img-thumbnail" style="max-width: 250px; max-height: 250px; object-fit: cover;">
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" id="foto_profil" name="foto_profil" class="form-control" accept="image/*" onchange="previewFoto(this)">
                                    <small class="text-muted">Format: JPG, PNG, JPEG (Max: 2MB)</small>
                                </div>
                                <div class="col-md-8">
                                    <form id="formProfil">
                                        <input type="hidden" name="old_foto" id="old_foto" value="<?= $user['foto_profil'] ?? '' ?>">
                                        
                                        <div class="form-group">
                                            <label for="nama"><b>Nama Lengkap:</b> <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="nama" name="nama" value="<?= $user['nama'] ?>" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email"><b>Email:</b> <span class="text-danger">*</span></label>
                                                    <input type="email" class="form-control" id="email" name="email" value="<?= $user['email'] ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="telepon"><b>Telepon:</b></label>
                                                    <input type="text" class="form-control" id="telepon" name="telepon" value="<?= $user['telepon'] ?? '' ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="jenis_kelamin"><b>Jenis Kelamin:</b></label>
                                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                                <option value="L" <?= ($user['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-Laki</option>
                                                <option value="P" <?= ($user['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="alamat"><b>Alamat:</b></label>
                                            <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= $user['alamat'] ?? '' ?></textarea>
                                        </div>

                                        <button type="button" class="btn btn-primary" onclick="updateProfil()">
                                            <i class="fa fa-save"></i> Simpan Perubahan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Password -->
                        <div class="tab-pane" id="password" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-6 offset-md-3">
                                    <form id="formPassword">
                                        <div class="form-group">
                                            <label for="password_lama"><b>Password Lama:</b> <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="password_lama" name="password_lama" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="password_baru"><b>Password Baru:</b> <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="password_baru" name="password_baru" required>
                                            <small class="text-muted">Minimal 6 karakter</small>
                                        </div>

                                        <div class="form-group">
                                            <label for="konfirmasi_password"><b>Konfirmasi Password Baru:</b> <span class="text-danger">*</span></label>
                                            <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                                        </div>

                                        <button type="button" class="btn btn-warning" onclick="updatePassword()">
                                            <i class="fa fa-lock"></i> Ubah Password
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
