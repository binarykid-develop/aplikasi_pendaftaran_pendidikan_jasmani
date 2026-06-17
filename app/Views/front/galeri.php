<?= $this->extend('front/layout'); ?>

<?= $this->section('styles') ?>
<style>
    /* Hero header */
    .gallery-hero {
        background: linear-gradient(135deg, #1f0000 0%, var(--brand-primary-deep) 56%, var(--brand-primary-dark) 100%);
        position: relative;
        overflow: hidden;
    }
    
    .gallery-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 80% 20%, rgba(178, 0, 0, 0.15) 0%, transparent 50%);
        pointer-events: none;
    }

    /* Gallery Filter Styling */
    .gallery-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-bottom: 2rem;
        justify-content: center;
    }
    
    .gallery-filter-btn {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        border-radius: 50px;
        padding: 0.55rem 1.4rem;
        font-size: 0.88rem;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    
    .gallery-filter-btn:hover {
        background-color: #f8fafc;
        color: var(--brand-primary);
        border-color: var(--brand-primary-border);
        transform: translateY(-1px);
    }
    
    .gallery-filter-btn.active {
        background-color: var(--brand-primary) !important;
        border-color: var(--brand-primary) !important;
        color: #ffffff !important;
        box-shadow: 0 8px 20px rgba(178, 0, 0, 0.22);
    }
    
    /* Album Description Panel */
    .album-description-panel {
        max-width: 800px;
        margin: 0 auto 2.5rem auto;
        padding: 1.25rem 1.75rem;
        border-radius: 12px;
        background-color: #ffffff;
        border-left: 4px solid var(--brand-primary);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Gallery Grid & Cards */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.75rem;
    }
    
    .gallery-col {
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .gallery-card {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        cursor: pointer;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .gallery-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
        border-color: var(--brand-primary-border);
    }
    
    .gallery-img-wrapper {
        position: relative;
        aspect-ratio: 4/3;
        overflow: hidden;
        background-color: #f8fafc;
    }
    
    .gallery-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .gallery-card:hover .gallery-img-wrapper img {
        transform: scale(1.08);
    }
    
    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(31, 0, 0, 0.9) 0%, rgba(178, 0, 0, 0.4) 60%, rgba(0, 0, 0, 0) 100%);
        opacity: 0;
        transition: opacity 0.35s ease;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 1.25rem;
        z-index: 2;
    }
    
    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }
    
    .gallery-overlay-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0.8);
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.95);
        color: var(--brand-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        opacity: 0;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }
    
    .gallery-card:hover .gallery-overlay-icon {
        transform: translate(-50%, -50%) scale(1);
        opacity: 1;
    }
    
    .gallery-card-info {
        color: #ffffff;
        transform: translateY(10px);
        transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .gallery-card:hover .gallery-card-info {
        transform: translateY(0);
    }
    
    .gallery-card-title {
        font-size: 1rem;
        font-weight: 750;
        margin-bottom: 0.25rem;
        line-height: 1.35;
    }
    
    .gallery-card-category {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: rgba(255, 255, 255, 0.85);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Lightbox Custom Controls */
    .lightbox-img-container {
        position: relative;
        background-color: #0b1319;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .lightbox-control {
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        opacity: 0.6;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.6) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
    }
    
    .lightbox-control:hover {
        opacity: 1;
        background: var(--brand-primary) !important;
        border-color: var(--brand-primary) !important;
        transform: translateY(-50%) scale(1.08);
    }

    .lightbox-info-box {
        margin-top: 1.25rem;
        padding: 1.25rem 1.5rem;
        background-color: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        color: #ffffff;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="gallery-hero py-5">
    <div class="container py-4 position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-8 text-center text-lg-start">
                <span class="home-section-kicker text-white-50 mb-2 d-inline-flex align-items-center gap-2">
                    <i class="fas fa-camera-retro"></i> Dokumentasi
                </span>
                <h1 class="display-4 fw-bold text-white mb-2">Galeri Momen Kegiatan</h1>
                <p class="lead text-white-50 mb-0">Lihat keseriusan latihan fisik, pembinaan mental, dan kebersamaan para peserta PUSLATJAS.</p>
            </div>
            <div class="col-lg-4 text-center text-lg-end mt-4 mt-lg-0">
                <div class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-15 px-3 py-2 rounded-pill fs-6">
                    <i class="fas fa-images me-2 text-warning"></i> <?= !empty($galeri) ? count($galeri) : 0 ?> Album Latihan
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <?php if (!empty($galeri)): ?>
            
            <!-- Filter Bar -->
            <div class="gallery-filter mb-4" aria-label="Saring foto berdasarkan album">
                <button type="button" class="btn gallery-filter-btn active" data-filter="all">
                    <i class="fas fa-border-all me-1"></i> Semua Momen
                </button>
                <?php foreach ($galeri as $item): ?>
                    <button type="button" class="btn gallery-filter-btn" data-filter="<?= $item['id'] ?>" data-desc="<?= esc($item['keterangan'], 'attr') ?>">
                        <?= esc($item['judul']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Dynamic Album Description Panel -->
            <div class="album-description-panel" id="albumDescPanel">
                <h6 class="fw-bold text-primary mb-1" id="albumDescTitle">Semua Momen</h6>
                <p class="text-muted mb-0 small" id="albumDescText">Menampilkan seluruh dokumentasi foto dari berbagai program pelatihan dan kegiatan PUSLATJAS.</p>
            </div>

            <!-- Photo Grid -->
            <div class="gallery-grid" id="galleryGrid">
                <?php 
                $allPhotos = [];
                $photoIndex = 0;
                foreach ($galeri as $item) {
                    if (!empty($item['photos'])) {
                        foreach ($item['photos'] as $photo) {
                            $photo['album_title'] = $item['judul'];
                            $photo['album_keterangan'] = $item['keterangan'];
                            $photo['album_id'] = $item['id'];
                            $photo['global_index'] = $photoIndex++;
                            $allPhotos[] = $photo;
                        }
                    }
                }
                ?>

                <?php if (!empty($allPhotos)): ?>
                    <?php foreach ($allPhotos as $photo): ?>
                        <div class="gallery-col" data-album-id="<?= $photo['album_id'] ?>">
                            <div class="gallery-card" 
                                 data-bs-toggle="modal" 
                                 data-bs-target="#lightboxModal" 
                                 data-src="<?= base_url('assets-admin/foto-galeri/' . $photo['foto']) ?>"
                                 data-title="<?= esc($photo['album_title']) ?>"
                                 data-desc="<?= esc($photo['album_keterangan']) ?>">
                                 
                                <div class="gallery-img-wrapper">
                                    <img src="<?= base_url('assets-admin/foto-galeri/' . $photo['foto']) ?>" 
                                         data-src="<?= base_url('assets-admin/foto-galeri/' . $photo['foto']) ?>" 
                                         alt="<?= esc($photo['album_title']) ?>" 
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0NTAiIGhlaWdodD0iMzMwIiB2aWV3Qm94PSIwIDAgNDUwIDMzMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0iI2YxZjVmOSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk0YTNiOCI+R2FtYmFyIFRpZGFrIFRlcnNlZGlhPC90ZXh0Pjwvc3ZnPg==';">
                                    
                                    <div class="gallery-overlay">
                                        <div class="gallery-card-info">
                                            <div class="gallery-card-category">
                                                <i class="fas fa-folder-open"></i> <?= esc($photo['album_title']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="gallery-overlay-icon">
                                        <i class="fas fa-search-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-images fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada foto dalam album mana pun.</h5>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-images fa-5x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada galeri foto</h4>
                <p class="text-muted">Silakan kembali lagi nanti untuk melihat momen-momen kegiatan kami.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Unified Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative">
                <!-- Close Button -->
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 fs-5" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1060; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.8));"></button>
                
                <!-- Image Container -->
                <div class="lightbox-img-container">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'/%3E" id="lightboxImage" class="img-fluid w-100" alt="Preview" style="max-height: 75vh; object-fit: contain;">
                    
                    <!-- Navigation Controls -->
                    <button class="btn text-white position-absolute top-50 start-0 translate-middle-y ms-3 lightbox-control" id="prevBtn" type="button" style="z-index: 1055;">
                        <i class="fas fa-chevron-left fs-5"></i>
                    </button>
                    <button class="btn text-white position-absolute top-50 end-0 translate-middle-y me-3 lightbox-control" id="nextBtn" type="button" style="z-index: 1055;">
                        <i class="fas fa-chevron-right fs-5"></i>
                    </button>
                </div>
                
                <!-- Title & Description Info -->
                <div class="lightbox-info-box">
                    <h5 id="lightboxTitle" class="fw-bold mb-1"></h5>
                    <p id="lightboxDesc" class="mb-0 text-white-50 small"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    // 1. Filtering Logic
    const filterButtons = document.querySelectorAll('.gallery-filter-btn');
    const galleryCols = document.querySelectorAll('.gallery-col');
    const albumDescPanel = document.getElementById('albumDescPanel');
    const albumDescTitle = document.getElementById('albumDescTitle');
    const albumDescText = document.getElementById('albumDescText');
    
    // Store array of currently visible photo elements for lightbox navigation
    let visiblePhotos = Array.from(galleryCols);

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            // Set active class
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');
            
            // Update description panel
            if (filterValue === 'all') {
                albumDescTitle.textContent = 'Semua Momen';
                albumDescText.textContent = 'Menampilkan seluruh dokumentasi foto dari berbagai program pelatihan dan kegiatan PUSLATJAS.';
            } else {
                albumDescTitle.textContent = this.textContent.trim();
                albumDescText.textContent = this.getAttribute('data-desc') || 'Dokumentasi untuk album ini.';
            }

            // Filter items in the grid
            visiblePhotos = [];
            galleryCols.forEach(col => {
                const itemAlbumId = col.getAttribute('data-album-id');
                if (filterValue === 'all' || itemAlbumId === filterValue) {
                    col.style.display = 'block';
                    // Trigger a reflow then opacity transition
                    setTimeout(() => {
                        col.style.opacity = '1';
                        col.style.transform = 'scale(1)';
                    }, 50);
                    visiblePhotos.push(col);
                } else {
                    col.style.opacity = '0';
                    col.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        col.style.display = 'none';
                    }, 300); // match transition duration
                }
            });
        });
    });

    // 2. Lightbox Slideshow Logic
    const lightboxModalEl = document.getElementById('lightboxModal');
    if (!lightboxModalEl) return;

    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxDesc = document.getElementById('lightboxDesc');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    let currentPhotoIndex = 0; // index in the visiblePhotos array

    function updateLightboxContent(index) {
        if (index < 0 || index >= visiblePhotos.length) return;
        
        currentPhotoIndex = index;
        const cardEl = visiblePhotos[index].querySelector('.gallery-card');
        const imgSrc = cardEl.getAttribute('data-src');
        const imgTitle = cardEl.getAttribute('data-title');
        const imgDesc = cardEl.getAttribute('data-desc');

        lightboxImage.src = imgSrc;
        lightboxTitle.textContent = imgTitle;
        lightboxDesc.textContent = imgDesc || 'Tidak ada deskripsi.';
    }

    // Set up click listener on cards to open lightbox
    document.getElementById('galleryGrid')?.addEventListener('click', function (e) {
        const card = e.target.closest('.gallery-card');
        if (!card) return;

        const parentCol = card.closest('.gallery-col');
        const indexInVisible = visiblePhotos.indexOf(parentCol);
        if (indexInVisible !== -1) {
            updateLightboxContent(indexInVisible);
        }
    });

    // Navigation Button events
    prevBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (visiblePhotos.length <= 1) return;
        let prevIdx = currentPhotoIndex - 1;
        if (prevIdx < 0) prevIdx = visiblePhotos.length - 1; // loop to end
        updateLightboxContent(prevIdx);
    });

    nextBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (visiblePhotos.length <= 1) return;
        let nextIdx = currentPhotoIndex + 1;
        if (nextIdx >= visiblePhotos.length) nextIdx = 0; // loop to start
        updateLightboxContent(nextIdx);
    });

    // Keyboard events
    document.addEventListener('keydown', function (e) {
        // Only trigger if modal is open/visible
        if (!lightboxModalEl.classList.contains('show')) return;

        if (e.key === 'ArrowLeft') {
            prevBtn.click();
        } else if (e.key === 'ArrowRight') {
            nextBtn.click();
        }
    });
})();
</script>
<?= $this->endSection() ?>
