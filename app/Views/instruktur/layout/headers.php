<!-- header area start -->
<div class="header-area">
    <div class="row align-items-center">
        <!-- nav and search button -->
        <div class="col-md-6 col-sm-8 clearfix">
            <div class="nav-btn pull-left">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="search-box pull-left">
                <h4 class="mt-3">Portal Instruktur</h4>
            </div>
        </div>
        <!-- profile info -->
        <div class="col-md-6 col-sm-4 clearfix">
            <ul class="notification-area pull-right">
                <li id="full-view"><i class="ti-fullscreen"></i></li>
                <li id="full-view-exit"><i class="ti-zoom-out"></i></li>
            </ul>
        </div>
    </div>
</div>
<!-- header area end -->

<!-- page title area start -->
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left"><?= $title ?? 'Portal Instruktur' ?></h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="<?= base_url('instruktur/dashboard') ?>">Dashboard</a></li>
                    <?php if (isset($breadcrumb)): ?>
                        <?php foreach ($breadcrumb as $item): ?>
                            <li><span><?= $item ?></span></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            <div class="user-profile pull-right">
                <?php 
                $fotoInstruktur = session()->get('foto_profil') ?? 'default.png';
                $fotoPath = ($fotoInstruktur && $fotoInstruktur !== 'default.png') 
                    ? base_url('assets-admin/foto-instruktur/' . $fotoInstruktur) 
                    : base_url('assets-admin/images/author/avatar.png');
                ?>
                <img class="avatar user-thumb" src="<?= $fotoPath ?>" alt="avatar">
                <h4 class="user-name dropdown-toggle" data-toggle="dropdown"><?= session()->get('nama_instruktur') ?? 'Instruktur' ?> <i class="fa fa-angle-down"></i></h4>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="<?= base_url('instruktur/profil') ?>">Profil Saya</a>
                    <a class="dropdown-item logout-link" href="<?= base_url('logout') ?>">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- page title area end -->
