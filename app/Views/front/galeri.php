<?= $this->extend('front/layout'); ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Galeri Foto</h1>
        <p class="lead">Lihat momen-momen kegiatan pelatihan kami</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-5">
    <div class="container">
        <?php if (!empty($galeri)): ?>
            <?php foreach ($galeri as $item): ?>
            <div class="mb-5">
                <h3 class="mb-3"><?= $item['judul'] ?></h3>
                <p class="text-muted mb-4"><?= $item['keterangan'] ?></p>
                
                <div class="row g-3">
                    <?php if (!empty($item['photos'])): ?>
                        <?php foreach ($item['photos'] as $photo): ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="gallery-item">
                                <img src="http://localhost:8080/assets-admin/foto-galeri/<?= $photo['foto'] ?>" 
                                     alt="<?= $item['judul'] ?>" 
                                     class="img-fluid rounded shadow-sm gallery-img"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#imageModal<?= $photo['id'] ?>"
                                     onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                            </div>
                        </div>

                        <!-- Modal for Image -->
                        <div class="modal fade" id="imageModal<?= $photo['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?= $item['judul'] ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="http://localhost:8080/assets-admin/foto-galeri/<?= $photo['foto'] ?>" 
                                             alt="<?= $item['judul'] ?>" 
                                             class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-muted">Tidak ada foto</p>
                        </div>
                    <?php endif; ?>
                </div>
                <hr class="my-5">
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-images fa-5x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada galeri foto</h4>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
