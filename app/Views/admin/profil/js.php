<script type="text/javascript">
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    function previewFoto(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-foto').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateProfil() {
        Swal.fire({
            title: 'Yakin update profil?',
            text: "Pastikan data yang diisi sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, update!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = new FormData($('#formProfil')[0]);
                
                // Tambahkan foto profil jika ada
                var fotoProfil = $('#foto_profil')[0].files[0];
                if (fotoProfil) {
                    formData.append('foto_profil', fotoProfil);
                }

                $.ajax({
                    url: '<?= base_url('admin/profil/update') ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'JSON',
                    success: function(response) {
                        if (response.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Terjadi kesalahan: ' + xhr.status, 'error');
                    }
                });
            }
        });
    }

    function updatePassword() {
        var passwordBaru = $('#password_baru').val();
        var konfirmasiPassword = $('#konfirmasi_password').val();

        if (passwordBaru !== konfirmasiPassword) {
            Swal.fire('Error', 'Password baru dan konfirmasi password tidak sama!', 'error');
            return;
        }

        Swal.fire({
            title: 'Yakin ubah password?',
            text: "Password lama Anda akan diganti dengan password baru.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, ubah!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('admin/profil/updatePassword') ?>',
                    type: 'POST',
                    data: $('#formPassword').serialize(),
                    dataType: 'JSON',
                    success: function(response) {
                        if (response.sukses) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                $('#formPassword')[0].reset();
                            });
                        } else {
                            Swal.fire('Gagal', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Terjadi kesalahan: ' + xhr.status, 'error');
                    }
                });
            }
        });
    }
</script>
