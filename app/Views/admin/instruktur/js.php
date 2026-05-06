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

    var method;

    $(function() {
        _getInstruktur();
    });

    function _getInstruktur() {
        $("#viewTable").DataTable({
            processing: true,
            responsive: true,
            lengthChange: false,
            autoWidth: false,
            language: {
                searchPlaceholder: 'Cari...',
                sSearch: '',
                lengthMenu: '_MENU_',
                emptyTable: 'Tidak ada data'
            },
            "order": [],
            "columnDefs": [{
                "targets": [0],
                "orderable": false
            }],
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
            ],
            "ajax": {
                "url": "<?= site_url('admin/instruktur/getData') ?>",
                "type": "GET",
                "cache": false,
            },
        });
    }

    function _btnAdd() {
        method = 'add';
        $.ajax({
            url: "<?= site_url('admin/instruktur/form') ?>",
            method: "POST",
            success: function(response) {
                $('#formData').html(response).removeClass('d-none');
                $('#viewData').addClass('d-none');
            },
            error: function(xhr) {
                alert('Gagal memuat form: ' + xhr.status + "\n" + xhr.responseText);
            },
        });
    }

    function _btnEdit(id, nama) {
        method = 'edit';
        $.ajax({
            url: "<?= site_url('admin/instruktur/form') ?>",
            method: "POST",
            success: function(response) {
                $('#formData').html(response).removeClass('d-none');
                $('#viewData').addClass('d-none');

                // Setelah form dimuat, ambil data dan isi formnya
                $.ajax({
                    url: "<?= site_url('admin/instruktur/get_edit') ?>",
                    type: 'POST',
                    dataType: "JSON",
                    data: {
                        id: id
                    },
                    success: function(data) {
                        $('#formInput [name=id]').val(data.id);
                        $('#formInput [name=nama_lengkap]').val(data.nama_lengkap);
                        $('#formInput [name=email]').val(data.email);
                        $('#formInput [name=no_telepon]').val(data.no_telepon);
                        $('#formInput [name=spesialisasi]').val(data.spesialisasi);
                        $('#formInput [name=lokasi_pelatihan]').val(data.lokasi_pelatihan || '');
                        $('#formInput [name=status]').val(data.status);
                        $('#formInput [name=old_foto]').val(data.foto);
                        $('#formInput [name=username]').val(data.username || '');
                        $('#formInput [name=pengalaman]').val(data.pengalaman || '');
                        // Password tidak perlu di-populate (untuk keamanan)
                        
                        // Tampilkan preview foto jika ada
                        if (data.foto) {
                            $('#preview-img').attr('src', '<?= base_url("assets-admin/foto-instruktur/") ?>' + data.foto);
                            $('#preview-foto').show();
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat mengambil data untuk diedit');
                    }
                });
            },
            error: function(xhr) {
                alert('Gagal memuat form: ' + xhr.status + "\n" + xhr.responseText);
            },
        });
    }

    function _simpanData() {
        let url;
        if (method === 'add') {
            url = "<?= base_url('admin/instruktur/insert_data') ?>";
        } else {
            url = "<?= base_url('admin/instruktur/update_data') ?>";
        }

        // Validasi
        const requiredFields = {
            'nama_lengkap': 'Nama Lengkap',
            'email': 'Email',
            'no_telepon': 'No. Telepon',
            'spesialisasi': 'Spesialisasi',
            'lokasi_pelatihan': 'Lokasi Pelatihan',
            'status': 'Status'
        };

        let isValid = true;
        let firstInvalidField = null;
        
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        for (const id in requiredFields) {
            const fieldElement = $('#' + id);
            const fieldName = requiredFields[id];

            if (!fieldElement.val() || fieldElement.val().trim() === '') {
                isValid = false;
                fieldElement.addClass('is-invalid');
                fieldElement.after(`<div class="invalid-feedback">${fieldName} tidak boleh kosong.</div>`);

                if (!firstInvalidField) {
                    firstInvalidField = fieldElement;
                }
            }
        }

        if (!isValid) {
            Toast.fire({
                icon: 'warning',
                title: 'Harap lengkapi semua data yang wajib diisi.'
            });
            if (firstInvalidField) {
                firstInvalidField.focus();
            }
            return;
        }

        Swal.fire({
            title: 'Yakin data akan disimpan?',
            text: "Pastikan data yang diisi sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Gunakan FormData untuk upload file
                var formData = new FormData($('#formInput')[0]);
                
                // Debug: cek data yang dikirim
                console.log('Method:', method);
                console.log('ID:', formData.get('id'));
                console.log('Email:', formData.get('email'));
                
                $.ajax({
                    url: url,
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'JSON',
                    success: function(data) {
                        console.log('Response:', data);
                        if (data.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Data berhasil disimpan.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#formData').addClass('d-none').html('');
                            $('#viewData').removeClass('d-none');
                            $('#viewTable').DataTable().ajax.reload(null, false);
                        } else if (data.gagal) {
                            Swal.fire('Gagal', data.message || 'Email sudah terdaftar.', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Terjadi kesalahan: ' + xhr.status + ' ' + xhr.statusText, 'error');
                    }
                });
            }
        });
    }

    function _aktifkan(id, nama) {
        Swal.fire({
            title: 'Aktifkan Instruktur?',
            html: `<p>Anda akan mengaktifkan instruktur: <b>${nama}</b></p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, proses!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('admin/instruktur/aktifkan') ?>",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(response) {
                        if (response.sukses) {
                            Toast.fire({
                                icon: "success",
                                title: response.sukses
                            });
                            $('#viewTable').DataTable().ajax.reload(null, false);
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal aktivasi: ' + xhr.status + "\n" + xhr.responseText);
                    },
                });
            }
        });
    }

    function _nonaktifkan(id, nama) {
        Swal.fire({
            title: 'Nonaktifkan Instruktur?',
            html: `<p>Anda akan menonaktifkan instruktur: <b>${nama}</b></p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, proses!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('admin/instruktur/nonaktifkan') ?>",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(response) {
                        if (response.sukses) {
                            Toast.fire({
                                icon: "success",
                                title: response.sukses
                            });
                            $('#viewTable').DataTable().ajax.reload(null, false);
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal menonaktifkan: ' + xhr.status + "\n" + xhr.responseText);
                    },
                });
            }
        });
    }

    function _btnDelete(id, nama) {
        Swal.fire({
            title: 'Menghapus Instruktur?',
            html: `<p>Anda akan menghapus instruktur: <b>${nama}</b></p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('admin/instruktur/delete') ?>",
                    data: {
                        id: id
                    },
                    dataType: "JSON",
                    success: function(response) {
                        if (response.sukses) {
                            Toast.fire({
                                icon: "success",
                                title: response.sukses
                            });
                            $('#viewTable').DataTable().ajax.reload(null, false);
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus: ' + xhr.status + "\n" + xhr.responseText);
                    },
                });
            }
        });
    }
</script>
