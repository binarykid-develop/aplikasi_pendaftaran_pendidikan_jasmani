<script type="text/javascript">
    // 1. Konfigurasi CSRF Otomatis untuk semua AJAX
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
        // Tentukan URL getData berdasarkan halaman aktif
        var getDataUrl = '<?= site_url('admin/pendaftaran/getData') ?>';
        var emptyMessage = 'Tidak ada data pendaftar baru';
        
        <?php if ($active == 'pendaftaran_disetujui'): ?>
        getDataUrl = '<?= site_url('admin/pendaftaran/getDataDisetujui') ?>';
        emptyMessage = 'Tidak ada data pendaftar yang disetujui';
        <?php elseif ($active == 'pendaftaran_ditolak'): ?>
        getDataUrl = '<?= site_url('admin/pendaftaran/getDataDitolak') ?>';
        emptyMessage = 'Tidak ada data pendaftar yang ditolak';
        <?php endif; ?>

        _getPendaftaran(getDataUrl, emptyMessage);

        <?php if (session()->has('username')): ?>
        // Auto show WhatsApp modal
        $('#modalWhatsApp').modal('show');
        <?php endif; ?>
    });

    function _getPendaftaran(url, emptyMsg) {
        $("#viewTable").DataTable({
            processing: true,
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            language: {
                searchPlaceholder: 'Cari...',
                sSearch: '',
                lengthMenu: '_MENU_',
                emptyTable: emptyMsg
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
            ],
            "ajax": {
                "url": url,
                "type": "GET",
                "cache": false,
            },
        });
    }

    function _btnDetail(id) {
        $.ajax({
            url: "<?= site_url('admin/pendaftaran/getDetail') ?>",
            method: "POST",
            data: { id: id },
            success: function(response) {
                $('#formData').html(response).removeClass('d-none');
                $('#viewData').addClass('d-none');
            },
            error: function(xhr) {
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal memuat detail: ' + xhr.status
                });
            },
        });
    }

    function _btnSetujui(id, nama) {
        Swal.fire({
            title: 'Setujui Pendaftaran?',
            html: '<b>' + nama + '</b><br><br>Akun peserta akan otomatis dibuat dengan:<br>Username: dari email<br>Password: 123456',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-check"></i> Ya, Setujui',
            cancelButtonText: '<i class="fa fa-times"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= site_url('admin/pendaftaran/setujui/') ?>" + id,
                    method: "GET",
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Toast.fire({
                                icon: 'success',
                                title: 'Pendaftaran berhasil disetujui'
                            });
                            // Buka WhatsApp di tab baru
                            window.open(response.wa_url, '_blank');
                            // Reload tabel
                            $('#viewTable').DataTable().ajax.reload();
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: response.message || 'Gagal menyetujui pendaftaran'
                            });
                        }
                    },
                    error: function(xhr) {
                        Toast.fire({
                            icon: 'error',
                            title: 'Gagal menyetujui pendaftaran'
                        });
                    }
                });
            }
        });
    }

    function _btnTolak(id, nama) {
        Swal.fire({
            title: 'Tolak Pendaftaran?',
            html: '<b>' + nama + '</b>',
            icon: 'warning',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan',
            inputPlaceholder: 'Masukkan alasan penolakan...',
            inputAttributes: {
                'aria-label': 'Masukkan alasan penolakan'
            },
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-times"></i> Ya, Tolak',
            cancelButtonText: '<i class="fa fa-arrow-left"></i> Batal',
            inputValidator: (value) => {
                if (!value) {
                    return 'Alasan penolakan harus diisi!'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= site_url('admin/pendaftaran/tolak/') ?>" + id,
                    method: "POST",
                    data: { catatan_admin: result.value },
                    success: function(response) {
                        Toast.fire({
                            icon: 'success',
                            title: 'Pendaftaran berhasil ditolak'
                        });
                        $('#viewTable').DataTable().ajax.reload();
                    },
                    error: function(xhr) {
                        Toast.fire({
                            icon: 'error',
                            title: 'Gagal menolak pendaftaran'
                        });
                    }
                });
            }
        });
    }

    function _btnBack() {
        $('#formData').addClass('d-none');
        $('#viewData').removeClass('d-none');
    }
</script>
