<script>
    $(document).ready(function() {
        var table = $('#tableGaleri').DataTable({
            "processing": true,
            "ajax": {
                "url": "<?= base_url('admin/galeri/getData') ?>",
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
                }
            ],
            "columnDefs": [{
                "orderable": false,
                "targets": [0, 1, 4]
            }]
        });

        $('#btnTambahData').click(function() {
            $('#viewData').addClass('d-none');
            $('#formData').removeClass('d-none');
            $.ajax({
                url: "<?= base_url('admin/galeri/form') ?>",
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
            url = "<?= base_url('admin/galeri/insert_data') ?>";
        } else {
            url = "<?= base_url('admin/galeri/update_data') ?>";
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
                    text: 'Mengupload foto...',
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
                        text: 'Data galeri berhasil disimpan',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(function() {
                        $('#formData').addClass('d-none').html('');
                        $('#viewData').removeClass('d-none');
                        $('#tableGaleri').DataTable().ajax.reload();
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

    function _btnEdit(id, judul) {
        $('#viewData').addClass('d-none');
        $('#formData').removeClass('d-none');

        $.ajax({
            url: "<?= base_url('admin/galeri/form') ?>",
            type: "post",
            success: function(response) {
                $('#formData').html(response);
                $.ajax({
                    url: "<?= base_url('admin/galeri/get_edit') ?>",
                    type: "post",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(result) {
                        $('#id').val(result.id);
                        $('#judul').val(result.judul);
                        $('#keterangan').val(result.keterangan);
                        
                        // Show existing photos
                        if (result.photos && result.photos.length > 0) {
                            $('#existingPhotos').show();
                            var photosHtml = '';
                            result.photos.forEach(function(photo) {
                                photosHtml += '<div class="col-md-2 col-4 mb-3">' +
                                            '<div class="position-relative">' +
                                            '<img src="<?= base_url() ?>assets-admin/foto-galeri/' + photo.foto + '" class="img-fluid" style="width:100%; height:120px; object-fit:cover; border-radius:5px;">' +
                                            '<button type="button" class="btn btn-danger btn-sm position-absolute" style="top:5px; right:15px;" onclick="_deleteFoto(' + photo.id + ')">' +
                                            '<i class="fa fa-times"></i></button>' +
                                            '</div>' +
                                            '</div>';
                            });
                            $('#existingPhotosContainer').html(photosHtml);
                        }
                    }
                });
            }
        });
    }

    function _deleteFoto(fotoId) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Hapus foto ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/galeri/delete_foto') ?>",
                    type: "post",
                    data: {
                        id: fotoId
                    },
                    dataType: "JSON",
                    success: function(data) {
                        if (data.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Foto berhasil dihapus',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            // Reload the edit form
                            var galeriId = $('#id').val();
                            var judul = $('#judul').val();
                            _btnEdit(galeriId, judul);
                        }
                    }
                });
            }
        });
    }

    function _btnView(id, judul) {
        $('#viewData').addClass('d-none');
        $('#viewPhotos').removeClass('d-none');
        
        $.ajax({
            url: "<?= base_url('admin/galeri/view_photos') ?>",
            type: "post",
            data: { id: id },
            success: function(response) {
                $('#viewPhotos').html(response);
            }
        });
    }

    function _btnDelete(id, judul) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            html: "Anda yakin ingin menghapus galeri <strong>" + judul + "</strong> beserta semua fotonya?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('admin/galeri/delete') ?>",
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
                                text: 'Data galeri berhasil dihapus',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#tableGaleri').DataTable().ajax.reload();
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
</script>
