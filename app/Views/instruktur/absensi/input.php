<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="header-title mb-0">Input Absensi Harian</h4>
                            <small class="text-muted"><?= esc($jadwal['hari']) ?> | <?= esc($jadwal['jam_mulai']) ?> - <?= esc($jadwal['jam_selesai']) ?></small>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="<?= base_url('instruktur/absensi') ?>" class="btn btn-secondary btn-sm">
                                <i class="ti-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($sudah_absen)): ?>
                        <div class="alert alert-info">
                            <i class="ti-lock"></i> Absensi untuk tanggal <strong><?= date('d/m/Y', strtotime($tanggal)) ?></strong> sudah diinput dan tidak dapat diinput ulang. Pilih tanggal lain untuk menginput absensi.
                        </div>
                    <?php endif; ?>
                    <form action="<?= base_url('instruktur/absensi/simpan') ?>" method="POST" enctype="multipart/form-data" id="formAbsensi">
                        <?= csrf_field() ?>
                        <input type="hidden" name="jadwal_id" value="<?= esc($jadwal_id) ?>">
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal"><strong>Tanggal Absensi</strong></label>
                                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= esc($tanggal) ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button" class="btn btn-success mt-4" onclick="tandaiSemuaHadir()" <?= !empty($sudah_absen) ? 'disabled' : '' ?>>
                                    <i class="ti-check"></i> Tandai Semua Hadir
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="20%">Nama Peserta</th>
                                        <th width="15%">Status Kehadiran</th>
                                        <th width="10%">Waktu</th>
                                        <th width="25%">Keterangan</th>
                                        <th width="15%">Lampiran</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($absensi_data)): ?>
                                        <?php foreach ($absensi_data as $index => $peserta): ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php 
                                                        $fotoPeserta = !empty($peserta['foto']) 
                                                            ? base_url('uploads/pendaftaran/' . $peserta['foto']) 
                                                            : base_url('assets-admin/images/author/avatar.png');
                                                        ?>
                                                        <img src="<?= $fotoPeserta ?>" 
                                                             class="rounded-circle mr-2" width="40" height="40" alt="foto">
                                                        <div>
                                                            <strong><?= esc($peserta['nama_lengkap']) ?></strong><br>
                                                            <small class="text-muted"><?= esc($peserta['email']) ?></small>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="absensi[<?= $index ?>][kelas_peserta_id]" value="<?= esc($peserta['kelas_peserta_id']) ?>">
                                                </td>
                                                <td>
                                                    <select class="form-control form-control-sm status-kehadiran" 
                                                            name="absensi[<?= $index ?>][status_kehadiran]" <?= !empty($sudah_absen) ? 'disabled' : 'required' ?>>
                                                        <option value="hadir" <?= $peserta['status_kehadiran'] == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                                                        <option value="izin" <?= $peserta['status_kehadiran'] == 'izin' ? 'selected' : '' ?>>Izin</option>
                                                        <option value="sakit" <?= $peserta['status_kehadiran'] == 'sakit' ? 'selected' : '' ?>>Sakit</option>
                                                        <option value="alpha" <?= $peserta['status_kehadiran'] == 'alpha' ? 'selected' : '' ?>>Alpha</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="time" class="form-control form-control-sm" 
                                                           name="absensi[<?= $index ?>][waktu_absensi]" 
                                                           value="<?= esc($peserta['waktu_absensi']) ?>" <?= !empty($sudah_absen) ? 'disabled' : '' ?>>
                                                </td>
                                                <td>
                                                    <textarea class="form-control form-control-sm" rows="2" 
                                                              name="absensi[<?= $index ?>][keterangan]" 
                                                              placeholder="Catatan..." <?= !empty($sudah_absen) ? 'disabled' : '' ?>><?= esc($peserta['keterangan']) ?></textarea>
                                                </td>
                                                <td>
                                                    <input type="file" class="form-control-file form-control-sm" 
                                                           name="lampiran_<?= esc($peserta['kelas_peserta_id']) ?>" 
                                                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" <?= !empty($sudah_absen) ? 'disabled' : '' ?>>
                                                    <?php if (!empty($peserta['lampiran'])): ?>
                                                        <small class="text-success"><i class="ti-check"></i> File tersedia</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?= base_url('instruktur/absensi/riwayat/' . $peserta['kelas_peserta_id']) ?>" 
                                                       class="btn btn-info btn-sm" title="Lihat Riwayat">
                                                        <i class="ti-clipboard"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada peserta di kelas ini</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if (!empty($absensi_data) && empty($sudah_absen)): ?>
                            <div class="row mt-4">
                                <div class="col-12 text-right">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti-save"></i> Simpan Absensi
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Ubah tanggal dan reload
    $('#tanggal').on('change', function() {
        var tanggal = $(this).val();
        window.location.href = '<?= base_url('instruktur/absensi/input/' . $jadwal_id) ?>?tanggal=' + tanggal;
    });

    // Validasi form
    $('#formAbsensi').on('submit', function(e) {
        var isValid = true;
        $('.status-kehadiran').each(function() {
            if ($(this).val() == '') {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Error',
                text: 'Semua status kehadiran harus diisi!'
            });
        }
    });
});

// Tandai semua hadir
function tandaiSemuaHadir() {
    $('.status-kehadiran').val('hadir');
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Semua peserta ditandai hadir',
        showConfirmButton: false,
        timer: 1500
    });
}
</script>
<?= $this->endSection() ?>
