<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Aplikasi Pendaftaran Pendidikan Jasmani</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets-front/css/style.css') ?>">
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets-front/images/logo-puslatjas.png') ?>">
    
    <?= $this->renderSection('styles') ?>
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url() ?>">
                <img src="<?= base_url('assets-front/images/logo-puslatjas.png') ?>" alt="Logo Puslat Jas" style="height: 40px; width: auto;">
                <span>Pendidikan Jasmani</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($active) && $active == 'beranda') ? 'active' : '' ?>" href="<?= base_url() ?>">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($active) && $active == 'visi_misi') ? 'active' : '' ?>" href="<?= base_url('visi-misi') ?>">
                            <i class="fas fa-bullseye"></i> Visi & Misi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($active) && $active == 'galeri') ? 'active' : '' ?>" href="<?= base_url('front/galeri') ?>">
                            <i class="fas fa-images"></i> Galeri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($active) && $active == 'kontak') ? 'active' : '' ?>" href="<?= base_url('front/kontak') ?>">
                            <i class="fas fa-envelope"></i> Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('pendaftaran') ?>">
                            <i class="fas fa-user-plus"></i> Pendaftaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('login') ?>">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row g-4">
                <!-- About Section -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-dumbbell"></i> Pendidikan Jasmani
                    </h5>
                    <p class="text-white-50">
                        Lembaga pelatihan pendidikan jasmani terpercaya yang menyediakan program pelatihan berkualitas untuk meningkatkan kesehatan dan kebugaran Anda.
                    </p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Menu</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?= base_url() ?>" class="text-white-50 text-decoration-none">
                                <i class="fas fa-chevron-right fa-sm"></i> Beranda
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?= base_url('visi-misi') ?>" class="text-white-50 text-decoration-none">
                                <i class="fas fa-chevron-right fa-sm"></i> Visi & Misi
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?= base_url('front/galeri') ?>" class="text-white-50 text-decoration-none">
                                <i class="fas fa-chevron-right fa-sm"></i> Galeri
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?= base_url('front/kontak') ?>" class="text-white-50 text-decoration-none">
                                <i class="fas fa-chevron-right fa-sm"></i> Kontak
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?= base_url('pendaftaran') ?>" class="text-white-50 text-decoration-none">
                                <i class="fas fa-chevron-right fa-sm"></i> Pendaftaran
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Jl. Pendidikan No. 123, Jakarta
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            (021) 1234-5678
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            info@pendidikanjasmani.com
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock me-2"></i>
                            Senin - Sabtu: 08:00 - 17:00
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="fw-bold mb-3">Newsletter</h5>
                    <p class="text-white-50 small">
                        Dapatkan informasi terbaru tentang program dan kegiatan kami.
                    </p>
                    <form class="mt-3">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email Anda" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <hr class="my-4 bg-white opacity-25">

            <!-- Copyright -->
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-white-50 small">
                        &copy; <?= date('Y') ?> Aplikasi Pendaftaran Pendidikan Jasmani. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-white-50 small">
                        Developed with <i class="fas fa-heart text-danger"></i> using CodeIgniter 4
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-4 shadow" style="display: none; width: 50px; height: 50px; z-index: 1000;">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (optional, if needed) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?= base_url('assets-front/js/script.js') ?>"></script>
    
    <!-- Back to Top Script -->
    <script>
        // Back to Top Button
        const backToTopBtn = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.style.display = 'block';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });
        
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
