<script>
    $(document).ready(function() {
        var table = $('#tableJadwal').DataTable({
            "processing": true,
            "ajax": {
                "url": "<?= base_url('admin/jadwal/getData') ?>",
                "type": "POST"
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
                }
            ],
            "columnDefs": [{
                "orderable": false,
                "targets": [0, 5]
            }]
        });

        $('#btnTambahData').click(function() {
            $('#viewData').addClass('d-none');
            $('#formData').removeClass('d-none');
            $.ajax({
                url: "<?= base_url('admin/jadwal/form') ?>",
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
            url = "<?= base_url('admin/jadwal/insert_data') ?>";
        } else {
            url = "<?= base_url('admin/jadwal/update_data') ?>";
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
                        text: 'Data jadwal berhasil disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        $('#formData').addClass('d-none').html('');
                        $('#viewData').removeClass('d-none');
                        $('#tableJadwal').DataTable().ajax.reload();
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

    function _btnEdit(id, hari) {
        $('#viewData').addClass('d-none');
        $('#formData').removeClass('d-none');

        $.ajax({
            url: "<?= base_url('admin/jadwal/form') ?>",
            type: "post",
            success: function(response) {
                $('#formData').html(response);
                $.ajax({
                    url: "<?= base_url('admin/jadwal/get_edit') ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(result) {
                        $('#id').val(result.id);
                        $('#hari').val(result.hari);
                        $('#jam_mulai').val(result.jam_mulai);
                        $('#jam_selesai').val(result.jam_selesai);
                        $('#lokasi').val((result.lokasi || '').toLowerCase());
                        $('#keterangan').val(result.keterangan);
                        $('#status').val(result.status);

                        // Filter instruktur sesuai lokasi, lalu set instruktur terpilih
                        if (typeof filterInstrukturByLokasi === 'function') {
                            filterInstrukturByLokasi(false);
                        }
                        $('#instruktur_id').val(result.instruktur_id);
                    }
                });
            }
        });
    }

    function _btnDelete(id, hari) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            html: "Anda yakin ingin menghapus jadwal <strong>" + hari + "</strong>?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/jadwal/delete') ?>",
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
                                text: 'Data jadwal berhasil dihapus',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tableJadwal').DataTable().ajax.reload();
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

    function _aktifkan(id, hari) {
        Swal.fire({
            title: 'Konfirmasi Aktifkan',
            html: "Anda yakin ingin mengaktifkan jadwal <strong>" + hari + "</strong>?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Aktifkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/jadwal/aktifkan') ?>",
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
                                text: 'Jadwal berhasil diaktifkan',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tableJadwal').DataTable().ajax.reload();
                        }
                    }
                });
            }
        });
    }

    function _nonaktifkan(id, hari) {
        Swal.fire({
            title: 'Konfirmasi Non-Aktifkan',
            html: "Anda yakin ingin menonaktifkan jadwal <strong>" + hari + "</strong>?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Non-Aktifkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/jadwal/nonaktifkan') ?>",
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
                                text: 'Jadwal berhasil dinonaktifkan',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tableJadwal').DataTable().ajax.reload();
                        }
                    }
                });
            }
        });
    }
</script>
