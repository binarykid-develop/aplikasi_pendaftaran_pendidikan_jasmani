<div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="header-title"><i class="fa fa-plus-circle"></i> Form Adopsi Peserta</h4>
        <button type="button" class="btn btn-secondary btn-sm" onclick="_btnBack()">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
    </div>

    <div class="alert alert-success">
        <h6 class="mb-2"><i class="fa fa-user"></i> <strong><?= $peserta['nama_lengkap'] ?></strong></h6>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-1"><i class="fa fa-envelope"></i> <?= $peserta['email'] ?></p>
                <p class="mb-1"><i class="fa fa-phone"></i> <?= $peserta['no_telepon'] ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><i class="fa fa-calendar"></i> Periode: <?= date('d/m/Y', strtotime($transaksi['tanggal_mulai'])) ?> s/d <?= date('d/m/Y', strtotime($transaksi['tanggal_selesai'])) ?></p>
                <p class="mb-1"><i class="fa fa-map-marker"></i> Lokasi: <strong><?= strtoupper($transaksi['lokasi_pelatihan']) ?></strong></p>
            </div>
        </div>
    </div>

    <form id="formAdopsi">
        <input type="hidden" name="transaksi_id" value="<?= $transaksi['id'] ?>">
        <input type="hidden" name="peserta_id" value="<?= $peserta['id'] ?>">
        
        <div class="form-group">
            <label>Pilih Jadwal/Kelas <span class="text-danger">*</span></label>
            <small class="form-text text-muted mb-2">
                <i class="fa fa-info-circle"></i> Pilih satu atau beberapa jadwal kelas yang akan diikuti peserta ini
            </small>
            
            <?php if (!empty($jadwal_list)): ?>
                <div class="border rounded p-3">
                    <?php foreach ($jadwal_list as $jadwal): ?>
                        <div class="custom-control custom-checkbox mb-2">
                            <input type="checkbox" class="custom-control-input jadwal-checkbox" 
                                   id="jadwal_<?= $jadwal['id'] ?>" 
                                   name="jadwal_id[]" 
                                   value="<?= $jadwal['id'] ?>">
                            <label class="custom-control-label" for="jadwal_<?= $jadwal['id'] ?>">
                                <strong><?= $jadwal['hari'] ?></strong> | 
                                <span class="text-primary"><?= $jadwal['jam_mulai'] ?> - <?= $jadwal['jam_selesai'] ?></span> | 
                                <span class="text-muted"><?= $jadwal['lokasi'] ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="errorJadwal" class="text-danger small mt-1" style="display:none;">
                    <i class="fa fa-exclamation-circle"></i> Pilih minimal satu jadwal!
                </div>
            <?php else: ?>
                <div class="alert alert-warning mt-2">
                    <i class="fa fa-exclamation-triangle"></i> Anda belum memiliki jadwal kelas. Silakan hubungi admin untuk membuat jadwal.
                </div>
            <?php endif; ?>
        </div>

        <hr>

        <div class="form-group">
            <button type="button" class="btn btn-success" onclick="_submitAdopsi()" <?= empty($jadwal_list) ? 'disabled' : '' ?>>
                <i class="fa fa-check"></i> Adopsi Peserta ke Kelas
            </button>
            <button type="button" class="btn btn-secondary" onclick="_btnBack()">
                <i class="fa fa-times"></i> Batal
            </button>
        </div>
    </form>

    <div class="alert alert-info">
        <h6 class="font-weight-bold mb-2"><i class="fa fa-info-circle"></i> Informasi:</h6>
        <ul class="mb-0 pl-4">
            <li>Setelah peserta di-adopsi, mereka akan muncul di daftar absensi Anda</li>
            <li>Peserta dapat terdaftar di beberapa jadwal/kelas sekaligus</li>
            <li>Anda bisa melakukan absensi dan penilaian untuk peserta ini di setiap kelas yang dipilih</li>
        </ul>
    </div>
</div>

<script>
function _submitAdopsi() {
    // Validasi: minimal satu checkbox harus dipilih
    const checkedBoxes = $('.jadwal-checkbox:checked').length;
    
    if (checkedBoxes === 0) {
        $('#errorJadwal').show();
        Toast.fire({
            icon: 'warning',
            title: 'Pilih minimal satu jadwal!'
        });
        return false;
    }
    
    $('#errorJadwal').hide();
    let formData = new FormData($('#formAdopsi')[0]);
    
    $.ajax({
        url: "<?= site_url('instruktur/adopsi-peserta/prosesAdopsi') ?>",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                Toast.fire({
                    icon: 'success',
                    title: response.message
                });
                $('#viewTable').DataTable().ajax.reload();
                _btnBack();
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message
                });
            }
        },
        error: function(xhr) {
            Toast.fire({
                icon: 'error',
                title: 'Gagal mengadopsi peserta'
            });
        }
    });
}

function _btnBack() {
    $('#formData').addClass('d-none');
    $('#viewData').removeClass('d-none');
}

// Hilangkan error saat checkbox dicentang
$(document).on('change', '.jadwal-checkbox', function() {
    if ($('.jadwal-checkbox:checked').length > 0) {
        $('#errorJadwal').hide();
    }
});
</script>
