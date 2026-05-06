<?= $this->extend('instruktur/layout/main_layout'); ?>
<?= $this->section('content') ?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="header-title"><i class="fa fa-users"></i> Daftar Peserta yang Sudah Di-Adopsi</h4>
                        <a href="<?= base_url('instruktur/adopsi-peserta') ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Adopsi Peserta Baru
                        </a>
                    </div>

                    <div class="data-tables">
                        <table id="tablePesertaSaya" class="table table-bordered table-striped">
                            <thead class="text-capitalize">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Peserta</th>
                                    <th style="width: 200px;">Paket</th>
                                    <th style="width: 150px;">Jadwal</th>
                                    <th class="text-center" style="width: 150px;">Periode</th>
                                    <th class="text-center" style="width: 100px;">Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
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

    $(function() {
        $("#tablePesertaSaya").DataTable({
            processing: true,
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            language: {
                searchPlaceholder: 'Cari...',
                sSearch: '',
                lengthMenu: '_MENU_',
                emptyTable: 'Belum ada peserta yang di-adopsi'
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
                "url": "<?= site_url('instruktur/adopsi-peserta/getDataPesertaSaya') ?>",
                "type": "GET",
                "cache": false,
            },
        });
    });
</script>
<?= $this->endSection() ?>
