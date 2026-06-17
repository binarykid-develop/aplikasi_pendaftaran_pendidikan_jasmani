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

    let dataTable = null;

    $(function() {
        _getPaket();
        
        // Event listener untuk filter lokasi
        $('#filterLokasi').on('change', function() {
            if (dataTable) {
                dataTable.destroy();
            }
            _getPaket();
        });
        
        // Event listener untuk reset filter
        $('#btnResetFilter').on('click', function() {
            $('#filterLokasi').val('');
            if (dataTable) {
                dataTable.destroy();
            }
            _getPaket();
        });
    });

    function _getPaket() {
        const filterLokasi = $('#filterLokasi').val();
        
        dataTable = $("#viewTable").DataTable({
            processing: true,
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            language: {
                searchPlaceholder: 'Cari paket...',
                sSearch: '',
                lengthMenu: '_MENU_',
                emptyTable: 'Tidak ada paket tersedia untuk lokasi yang dipilih'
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
                "url": "<?= site_url('peserta/paket/getData') ?>",
                "type": "GET",
                "cache": false,
                "data": function(d) {
                    d.lokasi = filterLokasi;
                }
            },
        });
    }

    function _btnPilih(id, namaPaket) {
        Swal.fire({
            title: 'Pilih Paket?',
            html: '<b>' + namaPaket + '</b><br><br>Anda akan diarahkan untuk mengisi lokasi dan upload bukti pembayaran.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-check"></i> Ya, Pilih',
            cancelButtonText: '<i class="fa fa-times"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Load form via AJAX
                $.ajax({
                    url: "<?= site_url('peserta/paket/getFormPilih') ?>",
                    method: "POST",
                    data: { paket_id: id },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Memuat...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        Swal.close();
                        $('#formData').html(response).removeClass('d-none');
                        $('#viewData').addClass('d-none');
                        
                        // Setup form submit handler
                        _setupFormSubmit();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal memuat form: ' + xhr.status
                        });
                    },
                });
            }
        });
    }

    function _setupFormSubmit() {
        $('#formPilihPaket').on('submit', function(e) {
            e.preventDefault();
            
            // Validasi
            var lokasi = $('#lokasi').val();
            var buktiFile = $('#bukti_pembayaran')[0].files[0];
            
            if (!lokasi) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Lokasi latihan harus dipilih!'
                });
                return;
            }
            
            if (!buktiFile) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Bukti pembayaran harus diupload!'
                });
                return;
            }

            // Konfirmasi
            Swal.fire({
                title: 'Konfirmasi Transaksi',
                html: 'Pastikan data sudah benar:<br><br>' +
                      '<strong>Lokasi:</strong> ' + $('#lokasi option:selected').text() + '<br>' +
                      '<strong>Bukti Pembayaran:</strong> ' + buktiFile.name + '<br><br>' +
                      'Admin akan notifikasi via WhatsApp untuk verifikasi.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-paper-plane"></i> Ya, Submit',
                cancelButtonText: '<i class="fa fa-times"></i> Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit via AJAX
                    var formData = new FormData(this);
                    
                    $.ajax({
                        url: "<?= site_url('peserta/paket/prosesPilih') ?>",
                        method: "POST",
                        data: formData,
                        dataType: "json",
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $('#btnSubmit').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                        },
                        success: function(response) {
                            $('#btnSubmit').prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Submit & Notifikasi Admin');
                            
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    html: 'Transaksi berhasil dibuat dengan kode: <strong>' + response.kode_transaksi + '</strong><br><br>' +
                                          'Anda akan diarahkan ke WhatsApp admin untuk konfirmasi.',
                                    confirmButtonText: '<i class="fa fa-whatsapp"></i> Lanjut ke WhatsApp'
                                }).then(() => {
                                    // Buka WhatsApp di tab baru
                                    window.open(response.wa_url, '_blank');
                                    
                                    // Kembali ke view data
                                    _btnBack();
                                    
                                    // Reload tabel
                                    $('#viewTable').DataTable().ajax.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: response.message || 'Terjadi kesalahan saat memproses transaksi'
                                });
                            }
                        },
                        error: function(xhr) {
                            $('#btnSubmit').prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Submit & Notifikasi Admin');
                            var message = 'Gagal memproses transaksi: ' + xhr.status;
                            var response = xhr.responseJSON || {};

                            if (response.message) {
                                message = response.message;
                            }

                            if (response.redirect) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Session Berakhir',
                                    text: message
                                }).then(function() {
                                    window.location.href = response.redirect;
                                });
                                return;
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: message
                            });
                        }
                    });
                }
            });
        });
    }

    function _btnBack() {
        $('#formData').addClass('d-none').html('');
        $('#viewData').removeClass('d-none');
    }

    // Logout handler
    $('.logout-link').on('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Keluar?',
            text: 'Anda yakin ingin keluar dari sistem?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('peserta/logout') ?>';
            }
        });
    });
</script>
