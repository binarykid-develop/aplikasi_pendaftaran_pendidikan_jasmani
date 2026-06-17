<div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="header-title"><i class="fa fa-shopping-cart"></i> Form Pemilihan Paket</h4>
        <button type="button" class="btn btn-secondary btn-sm" onclick="_btnBack()">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
    </div>

    <?= form_open_multipart('', ['id' => 'formPilihPaket']) ?>
    <input type="hidden" name="paket_id" value="<?= $paket['id'] ?>">
    
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <h5 class="mb-2"><strong><?= $paket['nama_paket'] ?></strong></h5>
                <div class="row">
                    <div class="col-md-6">
                        <?php $durasiLabel = ((int) ($paket['durasi_bulan'] ?? 0) > 0) ? $paket['durasi_bulan'] . ' Bulan' : 'Sampai Tes'; ?>
                        <p class="mb-1"><i class="fa fa-calendar"></i> <strong>Durasi:</strong> <?= $durasiLabel ?></p>
                        <?php 
                        $hargaAsli = $paket['harga'];
                        $diskon = $paket['diskon'] ?? 0;
                        $hargaSetelahDiskon = $hargaAsli - ($hargaAsli * $diskon / 100);
                        ?>
                        <?php if ($diskon > 0): ?>
                        <p class="mb-1">
                            <i class="fa fa-money"></i> <strong>Harga:</strong> 
                            <s class="text-muted">Rp <?= number_format($hargaAsli, 0, ',', '.') ?></s> 
                            <span class="text-success font-weight-bold">Rp <?= number_format($hargaSetelahDiskon, 0, ',', '.') ?></span>
                            <span class="badge badge-danger ml-2"><?= $diskon ?>% OFF</span>
                        </p>
                        <?php else: ?>
                        <p class="mb-1"><i class="fa fa-money"></i> <strong>Harga:</strong> Rp <?= number_format($hargaAsli, 0, ',', '.') ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <?php if (!empty($paket['fasilitas'])): ?>
                        <p class="mb-1"><strong>Fasilitas:</strong></p>
                        <ul class="mb-0 pl-4">
                            <?php 
                            $fasilitasArray = explode(',', $paket['fasilitas']);
                            foreach ($fasilitasArray as $fas): 
                            ?>
                            <li><?= trim($fas) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="lokasi">Pilih Lokasi Latihan <span class="text-danger">*</span></label>
                <?php $paketLokasi = $paket['lokasi'] ?? ''; ?>
                <?php if (!empty($paketLokasi)): ?>
                    <input type="hidden" name="lokasi" value="<?= esc($paketLokasi) ?>">
                    <select id="lokasi" class="form-control" disabled>
                        <option value="<?= esc($paketLokasi) ?>" selected>
                            <?= esc(ucwords(str_replace('_', ' ', $paketLokasi))) ?>
                        </option>
                    </select>
                    <small class="form-text text-muted">
                        <i class="fa fa-info-circle"></i> Lokasi ditentukan dari paket yang dipilih.
                    </small>
                <?php else: ?>
                    <select name="lokasi" id="lokasi" class="form-control" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php if (!empty($lokasi_list)): ?>
                            <?php foreach ($lokasi_list as $lok): ?>
                                <option value="<?= esc($lok['lokasi_pelatihan']) ?>">
                                    <?= esc($lok['lokasi_pelatihan']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" disabled>Belum ada lokasi tersedia</option>
                        <?php endif; ?>
                    </select>
                    <small class="form-text text-muted">
                        <i class="fa fa-info-circle"></i> Pilih lokasi latihan. Anda akan otomatis masuk ke kelas instruktur di lokasi tersebut.
                    </small>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="bukti_pembayaran">Upload Bukti Pembayaran <span class="text-danger">*</span></label>
                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                <small class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP (Max: 2MB)</small>
                <div id="preview" class="mt-2"></div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-warning">
                <h6><i class="fa fa-info-circle"></i> Informasi Pembayaran</h6>
                <p class="mb-1"><strong>Bank Mandiri</strong></p>
                <p class="mb-1">No. Rekening: <strong>11200-2039-2622</strong></p>
                <p class="mb-1">Atas Nama: <strong>CV Pusat Latihan Jasmani</strong></p>
                <hr>
                <p class="mb-0"><small>Silakan transfer sejumlah <strong>Rp <?= number_format($hargaSetelahDiskon, 0, ',', '.') ?></strong> dan upload bukti pembayaran di atas.</small></p>
            </div>
        </div>
    </div>

    <div class="form-group text-right">
        <button type="button" class="btn btn-secondary" onclick="_btnBack()">
            <i class="fa fa-times"></i> Batal
        </button>
        <button type="submit" class="btn btn-primary" id="btnSubmit">
            <i class="fa fa-paper-plane"></i> Submit & Notifikasi Admin
        </button>
    </div>
    <?= form_close() ?>
</div>

<script>
// Preview gambar bukti pembayaran
document.getElementById('bukti_pembayaran').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        const fileExtension = file.name.split('.').pop().toLowerCase();

        if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(fileExtension)) {
            Swal.fire({
                icon: 'error',
                title: 'Format Tidak Didukung',
                text: 'Format file harus JPG, JPEG, PNG, atau WEBP!'
            });
            this.value = '';
            document.getElementById('preview').innerHTML = '';
            return;
        }

        // Validasi ukuran file (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB!'
            });
            this.value = '';
            document.getElementById('preview').innerHTML = '';
            return;
        }

        // Preview
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('preview').innerHTML = 
                '<img src="' + event.target.result + '" class="img-thumbnail" style="max-width: 300px;">';
        };
        reader.readAsDataURL(file);
    }
});
</script>
