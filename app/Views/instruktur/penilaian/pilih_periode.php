<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">Pilih Periode Penilaian</h4>
                    <small class="text-muted">Kelas: <?= esc($jadwal['hari']) ?> | <?= esc($jadwal['jam_mulai']) ?> - <?= esc($jadwal['jam_selesai']) ?></small>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('instruktur/penilaian/input/' . $jadwal_id) ?>" method="GET">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="bulan"><strong>Bulan</strong></label>
                                    <select class="form-control" id="bulan" name="bulan" required>
                                        <option value="">-- Pilih Bulan --</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="tahun"><strong>Tahun</strong></label>
                                    <select class="form-control" id="tahun" name="tahun" required>
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php 
                                        $currentYear = date('Y');
                                        for ($i = $currentYear - 1; $i <= $currentYear + 1; $i++): 
                                        ?>
                                            <option value="<?= $i ?>" <?= $i == $currentYear ? 'selected' : '' ?>><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="ti-arrow-right"></i> Lanjutkan
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="mt-4">
                        <a href="<?= base_url('instruktur/penilaian') ?>" class="btn btn-secondary">
                            <i class="ti-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Set bulan saat ini sebagai default
    var currentMonth = <?= date('n') ?>;
    $('#bulan').val(currentMonth);
});
</script>
<?= $this->endSection() ?>
