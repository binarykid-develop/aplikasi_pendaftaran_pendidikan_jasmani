<!-- modernizr css -->
<script src="<?= base_url(); ?>assets-admin/js/vendor/modernizr-2.8.3.min.js"></script>

<!-- 1. Muat SATU jQuery (versi terbaru) di paling atas -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- 2. Muat semua plugin lain yang bergantung pada jQuery -->
<!-- bootstrap 4 js -->
<script src="<?= base_url(); ?>/assets-admin/js/popper.min.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/bootstrap.min.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/owl.carousel.min.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/metisMenu.min.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/jquery.slimscroll.min.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/jquery.slicknav.min.js"></script>

<script src="<?= base_url(); ?>/assets-admin/js/line-chart.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/pie-chart.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/plugins.js"></script>
<script src="<?= base_url(); ?>/assets-admin/js/scripts.js"></script>

<!-- sweetalert2 -->
<script src="<?= base_url(); ?>/assets-admin/js/sweetalert2.min.js"></script>

<!-- Logout Confirmation Script -->
<script>
$(document).ready(function() {
    // Handle semua link logout dengan class logout-link
    $('.logout-link').on('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: "Apakah Anda yakin ingin keluar dari sistem?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Logging out...',
                    text: 'Mohon tunggu',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Redirect ke logout
                window.location.href = '<?= base_url('admin/logout') ?>';
            }
        });
    });
});
</script>

<!-- 3. Muat DataTables dan ekstensinya -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<!-- 4. Terakhir, muat file JS custom Anda yang berisi logika DataTables -->
<?php
if ($active == 'pengguna') {
  echo view('admin/pengguna/js');
}
if ($active == 'instruktur') {
  echo view('admin/instruktur/js');
}
if ($active == 'paket') {
  echo view('admin/paket/js');
}
if ($active == 'jadwal') {
  echo view('admin/jadwal/js');
}
if ($active == 'galeri') {
  echo view('admin/galeri/js');
}
if ($active == 'profil') {
  echo view('admin/profil/js');
}
if (in_array($active, ['pendaftaran_baru', 'pendaftaran_disetujui', 'pendaftaran_ditolak'])) {
  echo view('admin/pendaftaran/js');
}
?>