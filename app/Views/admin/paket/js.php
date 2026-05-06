<script>
    $(document).ready(function() {
        var table = $('#tablePaket').DataTable({
            "processing": true,
            "ajax": {
                "url": "<?= base_url('admin/paket/getData') ?>",
                "type": "POST",
                "data": function(d) {
                    d.lokasi = $('#filterLokasi').val();
                    d.status = $('#filterStatus').val();
                }
            },
            "columns": [{
                    "data": "col1"
                },
                {
                    "data": "col2"
                },
                {
                    "data": "col3"
                },
                {
                    "data": "col4"
                },
                {
                    "data": "col5"
                },
                {
                    "data": "col6"
                },
                {
                    "data": "col7"
                }
            ],
            "columnDefs": [{
                "orderable": false,
                "targets": [0, 6]
            }]
        });

        // Event listener untuk filter
        $('#filterLokasi, #filterStatus').on('change', function() {
            table.ajax.reload();
        });

        // Event listener untuk reset filter
        $('#btnResetFilter').on('click', function() {
            $('#filterLokasi').val('');
            $('#filterStatus').val('');
            table.ajax.reload();
        });

        $('#btnTambahData').click(function() {
            $('#viewData').addClass('d-none');
            $('#formData').removeClass('d-none');
            $.ajax({
                url: "<?= base_url('admin/paket/form') ?>",
                type: "post",
                success: function(response) {
                    $('#formData').html(response);
                }
            });
        });
    });

    function _simpanData() {
        var id = $('#id').val();
        var formData = new FormData($('#formInput')[0]);

        var url;
        if (id == '') {
            url = "<?= base_url('admin/paket/insert_data') ?>";
        } else {
            url = "<?= base_url('admin/paket/update_data') ?>";
        }

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
            },
            success: function(data) {
                Swal.close();
                if (data.sukses) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data paket berhasil disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        $('#formData').addClass('d-none').html('');
                        $('#viewData').removeClass('d-none');
                        $('#tablePaket').DataTable().ajax.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message || 'Gagal menyimpan data'
                    });
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan sistem'
                });
            }
        });
    }

    function _btnEdit(id, nama) {
        $('#viewData').addClass('d-none');
        $('#formData').removeClass('d-none');

        $.ajax({
            url: "<?= base_url('admin/paket/form') ?>",
            type: "post",
            success: function(response) {
                $('#formData').html(response);
                $.ajax({
                    url: "<?= base_url('admin/paket/get_edit') ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(result) {
                        $('#id').val(result.id);
                        $('#nama_paket').val(result.nama_paket);
                        $('#durasi_bulan').val(result.durasi_bulan);
                        $('#harga').val(result.harga);
                        $('#diskon').val(result.diskon);
                        $('#kode_voucher').val(result.kode_voucher);
                        $('#lokasi').val(result.lokasi);
                        $('#status').val(result.status);
                        $('#tanggal_mulai').val(result.tanggal_mulai);
                        $('#tanggal_selesai').val(result.tanggal_selesai);
                        $('#deskripsi').val(result.deskripsi);
                        $('#fasilitas').val(result.fasilitas);
                    }
                });
            }
        });
    }

    function _btnDelete(id, nama) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            html: "Anda yakin ingin menghapus paket <strong>" + nama + "</strong>?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/paket/delete') ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if (data.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Data paket berhasil dihapus',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tablePaket').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.gagal || 'Gagal menghapus data'
                            });
                        }
                    }
                });
            }
        });
    }

    function _aktifkan(id, nama) {
        Swal.fire({
            title: 'Konfirmasi Aktifkan',
            html: "Anda yakin ingin mengaktifkan paket <strong>" + nama + "</strong>?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Aktifkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/paket/aktifkan') ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if (data.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Paket berhasil diaktifkan',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tablePaket').DataTable().ajax.reload();
                        }
                    }
                });
            }
        });
    }

    function _nonaktifkan(id, nama) {
        Swal.fire({
            title: 'Konfirmasi Non-Aktifkan',
            html: "Anda yakin ingin menonaktifkan paket <strong>" + nama + "</strong>?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Non-Aktifkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/paket/nonaktifkan') ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if (data.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Paket berhasil dinonaktifkan',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tablePaket').DataTable().ajax.reload();
                        }
                    }
                });
            }
        });
    }
</script>
