<!-- modernizr css -->
<script src="<?= base_url(); ?>assets-admin/js/vendor/modernizr-2.8.3.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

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

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<!-- Logout Confirmation Script -->
<script>
$(document).ready(function() {
    // Handle logout link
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
                window.location.href = '<?= base_url('logout') ?>';
            }
        });
    });

    // Show flash messages
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success') ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?= session()->getFlashdata('error') ?>',
            showConfirmButton: true
        });
    <?php endif; ?>
});
</script>
