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
        _getPengguna();
    });

    function _getPengguna() {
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
            }, ],
            "columns": [{
                    "data": "col1"
                },
                {
                    "data": "col2"
                },
                {
                    "data": "col3"
                },
            ],
            "ajax": {
                "url": "<?= site_url('admin/pengguna/getData') ?>",
                "type": "GET",
                "cache": false,
            },
        });
    }

    function _btnAdd() {
        method = 'add';
        $.ajax({
            url: "<?= site_url('admin/pengguna/form') ?>",
            method: "POST", // Method POST sudah aman karena ada $.ajaxSetup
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
            url: "<?= site_url('admin/pengguna/form') ?>",
            method: "POST",
            success: function(response) {
                $('#formData').html(response).removeClass('d-none');
                $('#viewData').addClass('d-none');

                // Setelah form dimuat, ambil data dan isi formnya
                $.ajax({
                    url: "<?= site_url('admin/pengguna/get_edit') ?>",
                    type: 'POST', // Ganti ke POST agar konsisten dan aman
                    dataType: "JSON",
                    data: {
                        id: id
                    },
                    success: function(data) {
                        // Isi semua field di form yang baru dimuat
                        $('#formInput [name=id]').val(data.id); // Pastikan ada input hidden id di form Anda
                        $('#formInput [name=nama]').val(data.nama);
                        $('#formInput [name=jenis_kelamin]').val(data.jenis_kelamin);
                        $('#formInput [name=telepon]').val(data.telepon);
                        $('#formInput [name=email]').val(data.email);
                        $('#formInput [name=username]').val(data.username);
                        $('#formInput [name=level]').val(data.level);
                        $('#formInput [name=alamat]').val(data.alamat);
                        
                        // Handle lokasi field visibility based on level
                        if(data.level === 'admin_cabang' || data.level === 'user') {
                            $('#lokasiRow').show();
                            $('#lokasi').attr('required', true);
                            $('#formInput [name=lokasi]').val(data.lokasi);
                        } else {
                            $('#lokasiRow').hide();
                            $('#lokasi').attr('required', false);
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
        // Tentukan URL berdasarkan mode (tambah atau edit)
        if (method === 'add') {
            url = "<?= base_url('admin/pengguna/insert_data') ?>";
        } else {
            url = "<?= base_url('admin/pengguna/update_data') ?>"; // URL baru untuk update
        }
        // --- MULAI BLOK VALIDASI ---
        // Daftar semua field yang wajib diisi
        const requiredFields = {
            'nama': 'Nama',
            'username': 'Username',
            'email': 'Email',
            'jenis_kelamin': 'Jenis Kelamin',
            'telepon': 'Telepon',
            'level': 'Level',
            'alamat': 'Alamat'
        };
        
        // Tambahkan lokasi ke required fields jika level adalah admin_cabang atau user
        const selectedLevel = $('#level').val();
        if(selectedLevel === 'admin_cabang' || selectedLevel === 'user') {
            requiredFields['lokasi'] = 'Lokasi';
        }

        let isValid = true;
        let firstInvalidField = null; // Untuk fokus ke field pertama yang error
        // Hapus semua tanda error sebelumnya
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        // Loop melalui setiap field yang wajib diisi
        for (const id in requiredFields) {
            const fieldElement = $('#' + id);
            const fieldName = requiredFields[id];

            // Cek apakah field kosong (trim() untuk menghapus spasi)
            if (!fieldElement.val() || fieldElement.val().trim() === '') {
                isValid = false;
                // Tambahkan class error dari Bootstrap
                fieldElement.addClass('is-invalid');
                // Tambahkan pesan error di bawah input
                fieldElement.after(`<div class="invalid-feedback">${fieldName} tidak boleh kosong.</div>`);

                // Simpan field pertama yang error untuk di-fokuskan nanti
                if (!firstInvalidField) {
                    firstInvalidField = fieldElement;
                }
            }
        }

        // Jika ada data yang tidak valid
        if (!isValid) {
            // Tampilkan notifikasi peringatan
            Toast.fire({
                icon: 'warning',
                title: 'Harap lengkapi semua data yang wajib diisi.'
            });
            // Fokuskan kursor ke field pertama yang kosong
            if (firstInvalidField) {
                firstInvalidField.focus();
            }
            return; // Hentikan eksekusi fungsi
        }
        // --- AKHIR BLOK VALIDASI ---

        // Jika semua data valid, lanjutkan dengan konfirmasi Swal
        Swal.fire({
            title: 'Yakin data akan disimpan?',
            text: "Pastikan data yang diisi sudah benar.",
            icon: 'question', // 'question' lebih cocok untuk konfirmasi
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: "POST",
                    data: $('#formInput').serialize(),
                    dataType: 'JSON',
                    success: function(data) {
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
                            Swal.fire('Gagal', `USERNAME: <b>${$("#username").val()}</b> sudah ada.`, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Terjadi kesalahan: ' + xhr.status + ' ' + xhr.statusText, 'error');
                    }
                });
            }
        });
    }

    function _active(id, nama) {
        Swal.fire({
            title: 'Aktivasi Akun?',
            html: `<p>Anda akan mengaktifkan akun user: <b>${nama}</b></p>`,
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
                    url: "<?= site_url('admin/pengguna/active') ?>",
                    data: {
                        id: id
                    }, // CSRF sudah di-handle oleh $.ajaxSetup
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

    function _deactive(id, nama) {
        Swal.fire({
            title: 'Nonaktifkan Akun?',
            html: `<p>Anda akan menonaktifkan akun user: <b>${nama}</b></p>`,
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
                    url: "<?= site_url('admin/pengguna/deactive') ?>",
                    data: {
                        id: id
                    }, // CSRF sudah di-handle oleh $.ajaxSetup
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
            title: 'Menghapus Akun?',
            html: `<p>Anda akan menghapus akun user: <b>${nama}</b></p>`,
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
                    url: "<?= site_url('admin/pengguna/delete') ?>",
                    data: {
                        id: id
                    }, // CSRF sudah di-handle oleh $.ajaxSetup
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