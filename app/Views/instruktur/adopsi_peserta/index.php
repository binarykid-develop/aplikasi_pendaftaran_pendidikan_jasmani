<?= $this->extend('instruktur/layout/main_layout'); ?>
<?= $this->section('content') ?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card" id="viewData">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="header-title"><i class="fa fa-users"></i> Daftar Peserta Aktif yang Belum Di-Adopsi</h4>
                        <a href="<?= base_url('instruktur/adopsi-peserta/peserta-saya') ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-list"></i> Peserta Saya
                        </a>
                    </div>

                    <?php if (!empty($lokasi)): ?>
                    <div class="alert alert-info">
                        <i class="fa fa-map-marker"></i> <strong>Lokasi Pelatihan Anda:</strong> <?= strtoupper($lokasi) ?>
                        <br><small>Menampilkan peserta yang sudah lunas di lokasi yang sama dengan Anda</small>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fa fa-exclamation-triangle"></i> Lokasi pelatihan Anda belum diatur. Silakan hubungi admin.
                    </div>
                    <?php endif; ?>

                    <div class="data-tables">
                        <table id="viewTable" class="table table-bordered table-striped">
                            <thead class="text-capitalize">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Peserta</th>
                                    <th>Paket</th>
                                    <th class="text-center" style="width: 100px;">Lokasi</th>
                                    <th class="text-center" style="width: 150px;">Periode Aktif</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div id='formData' class='card d-none'></div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="text/javascript">
    const csrfTokenName = '<?= csrf_token() ?>';
    const csrfHash = '<?= csrf_hash() ?>';
    
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfHash
        },
        data: {
            [csrfTokenName]: csrfHash
        }
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    $(function() {
        _getPeserta();
    });

    function _getPeserta() {
        $("#viewTable").DataTable({
            processing: true,
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            language: {
                searchPlaceholder: 'Cari...',
                sSearch: '',
                lengthMenu: '_MENU_',
                emptyTable: 'Tidak ada peserta yang tersedia untuk di-adopsi'
            },
            "order": [],
            "columnDefs": [{
                "targets": [0],
                "orderable": false
            }],
            "columns": [
                { "data": "col1" },
                { "data": "col2" },
                { "data": "col3" },
                { "data": "col4" },
                { "data": "col5" },
                { "data": "col6" },
            ],
            "ajax": {
                "url": "<?= site_url('instruktur/adopsi-peserta/getData') ?>",
                "type": "GET",
                "cache": false,
            },
        });
    }

    function _btnAdopsi(transaksiId, pesertaId, namaPeserta) {
        $.ajax({
            url: "<?= site_url('instruktur/adopsi-peserta/formAdopsi') ?>",
            method: "POST",
            data: { 
                transaksi_id: transaksiId,
                peserta_id: pesertaId
            },
            success: function(response) {
                $('#formData').html(response).removeClass('d-none');
                $('#viewData').addClass('d-none');
            },
            error: function(xhr) {
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal memuat form: ' + xhr.status
                });
            },
        });
    }

    function _btnBack() {
        $('#formData').addClass('d-none');
        $('#viewData').removeClass('d-none');
    }
</script>
<?= $this->endSection() ?>
