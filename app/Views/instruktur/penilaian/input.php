<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<?php
    $penilaian = $penilaian ?? [];
    $fieldValue = static fn (string $field, $default = '') => old($field, $penilaian[$field] ?? $default);
    $currentStatus = ($penilaian['status'] ?? 'draft') ?: 'draft';
    $isFinal = $currentStatus === 'final';
    $currentLampiran = $penilaian['lampiran'] ?? null;
    $currentLampiranUrl = $currentLampiran ? base_url('uploads/penilaian/' . $currentLampiran) : null;

    $jenisKelamin = strtoupper(substr((string) ($peserta['jenis_kelamin'] ?? ''), 0, 1));
    $isLaki = $jenisKelamin === 'L';
    $labelGender = $isLaki ? 'Laki-laki' : 'Perempuan';

    // helper tampilan nilai (read-only)
    $nilaiVal = static function (array $p, string $field) {
        return isset($p[$field]) && $p[$field] !== null && $p[$field] !== '' ? (float) $p[$field] : '';
    };
?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">
                        <i class="ti-clipboard"></i>
                        Evaluasi Bulanan Peserta
                    </h4>
                </div>

                <div class="card-body">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= esc(session()->getFlashdata('success')) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= esc(session()->getFlashdata('error')) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if ($isFinal): ?>
                        <div class="alert alert-info" role="alert">
                            Penilaian ini sudah final. Data tidak bisa diedit ulang oleh instruktur.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-4">
                        <div>
                            <h5 class="mb-1"><?= esc($peserta['nama_lengkap']) ?></h5>
                            <p class="text-muted mb-0"><?= esc($nama_bulan) ?> <?= esc($tahun) ?></p>
                        </div>
                        <span class="badge badge-<?= $currentStatus === 'final' ? 'success' : 'warning' ?> p-2">
                            <?= ucfirst(esc($currentStatus)) ?>
                        </span>
                    </div>

                    <form action="<?= base_url('instruktur/penilaian/simpan') ?>" method="POST" enctype="multipart/form-data" id="formPenilaian">
                        <?= csrf_field() ?>

                        <input type="hidden" name="kelas_peserta_id" value="<?= esc($peserta['kelas_peserta_id']) ?>">
                        <input type="hidden" name="bulan" value="<?= esc($bulan) ?>">
                        <input type="hidden" name="tahun" value="<?= esc($tahun) ?>">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Jenis Kelamin</label>
                                <div>
                                    <span class="badge badge-<?= $isLaki ? 'primary' : 'pink' ?> p-2">
                                        <i class="fa fa-<?= $isLaki ? 'mars' : 'venus' ?>"></i>
                                        <?= esc($labelGender) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-right">
                                <label>Status</label>
                                <div>
                                    <span class="badge badge-<?= $isFinal ? 'success' : 'warning' ?> p-2">
                                        <?= $isFinal ? 'Final' : 'Draft' ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <p class="text-muted small">
                            Masukkan <strong>hasil tes</strong> peserta. Nilai dihitung otomatis sesuai tabel penilaian
                            (<?= esc($labelGender) ?>).
                        </p>

                        <div class="card border mb-3">
                            <div class="card-header bg-light"><strong>Jasmani A &mdash; Lari 12 Menit</strong></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="lari">Lari 12 Menit (meter)</label>
                                        <input type="number" step="1" min="0" name="lari" id="lari" class="form-control hasil-input"
                                            value="<?= esc($fieldValue('lari')) ?>" placeholder="Contoh: 3150">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Nilai Lari <small class="text-muted">(Jasmani A)</small></label>
                                        <input type="text" id="nilai_lari" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_lari')) ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border mb-3">
                            <div class="card-header bg-light"><strong>Jasmani B</strong></div>
                            <div class="card-body">
                                <div class="row">
                                    <?php if ($isLaki): ?>
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <label for="pull_up">Pull Up</label>
                                            <input type="number" step="1" min="0" name="pull_up" id="pull_up" class="form-control hasil-input"
                                                value="<?= esc($fieldValue('pull_up')) ?>">
                                        </div>
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <label>Nilai Pull Up</label>
                                            <input type="text" id="nilai_pull_up" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_pull_up')) ?>" readonly>
                                        </div>
                                    <?php else: ?>
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <label for="chinning">Chinning</label>
                                            <input type="number" step="1" min="0" name="chinning" id="chinning" class="form-control hasil-input"
                                                value="<?= esc($fieldValue('chinning')) ?>">
                                        </div>
                                        <div class="col-md-6 col-lg-3 mb-3">
                                            <label>Nilai Chinning</label>
                                            <input type="text" id="nilai_chinning" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_chinning')) ?>" readonly>
                                        </div>
                                    <?php endif; ?>

                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <label for="sit_up">Sit Up</label>
                                        <input type="number" step="1" min="0" name="sit_up" id="sit_up" class="form-control hasil-input"
                                            value="<?= esc($fieldValue('sit_up')) ?>">
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <label>Nilai Sit Up</label>
                                        <input type="text" id="nilai_sit_up" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_sit_up')) ?>" readonly>
                                    </div>

                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <label for="push_up">Push Up</label>
                                        <input type="number" step="1" min="0" name="push_up" id="push_up" class="form-control hasil-input"
                                            value="<?= esc($fieldValue('push_up')) ?>">
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <label>Nilai Push Up</label>
                                        <input type="text" id="nilai_push_up" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_push_up')) ?>" readonly>
                                    </div>

                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <label for="shuttle_run">Shuttle Run (detik)</label>
                                        <input type="number" step="0.01" min="0" name="shuttle_run" id="shuttle_run" class="form-control hasil-input"
                                            value="<?= esc($fieldValue('shuttle_run')) ?>" placeholder="Contoh: 16.20">
                                    </div>
                                    <div class="col-md-6 col-lg-3 mb-3">
                                        <label>Nilai Shuttle Run</label>
                                        <input type="text" id="nilai_shuttle_run" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_shuttle_run')) ?>" readonly>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Nilai Jasmani B <small class="text-muted">(rata-rata 4 komponen)</small></label>
                                        <input type="text" id="nilai_jasmani_b" class="form-control font-weight-bold" value="<?= esc($nilaiVal($penilaian, 'nilai_jasmani_b')) ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border mb-3">
                            <div class="card-header bg-light"><strong>Jasmani C &mdash; Renang 25m</strong></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="renang">Renang 25m (detik)</label>
                                        <input type="number" step="0.01" min="0" name="renang" id="renang" class="form-control hasil-input"
                                            value="<?= esc($fieldValue('renang')) ?>" placeholder="Contoh: 14.00">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Nilai Renang</label>
                                        <input type="text" id="nilai_renang" class="form-control" value="<?= esc($nilaiVal($penilaian, 'nilai_renang')) ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Nilai Jasmani A &amp; B <small class="text-muted">((Jasmani A + Jasmani B) / 2)</small></label>
                                <input type="text" id="nilai_jasmani_a_jasmani_b" class="form-control font-weight-bold"
                                    value="<?= esc($nilaiVal($penilaian, 'nilai_jasmani_a_jasmani_b')) ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Nilai Akhir <small class="text-muted">((Jasmani A&amp;B)&times;0.8 + Renang&times;0.2)</small></label>
                                <input type="text" id="nilai_akhir" class="form-control form-control-lg font-weight-bold text-success"
                                    value="<?= esc($nilaiVal($penilaian, 'nilai_akhir')) ?>" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lampiran">Lampiran</label>
                                <input type="file" name="lampiran" id="lampiran" class="form-control-file">
                                <?php if ($currentLampiranUrl): ?>
                                    <small class="form-text text-muted">
                                        Lampiran saat ini:
                                        <a href="<?= esc($currentLampiranUrl) ?>" target="_blank" rel="noopener"><?= esc($currentLampiran) ?></a>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="catatan_instruktur">Catatan Instruktur</label>
                            <textarea name="catatan_instruktur" id="catatan_instruktur" class="form-control" rows="4"><?= esc($fieldValue('catatan_instruktur')) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between flex-wrap mt-4">
                            <a href="<?= base_url('instruktur/penilaian') ?>" class="btn btn-secondary">
                                <i class="ti-arrow-left"></i>
                                Kembali
                            </a>
                            <?php if (!$isFinal): ?>
                                <button type="submit" class="btn btn-success">
                                    <i class="ti-save"></i>
                                    Simpan Draft
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-success" disabled>
                                    <i class="ti-lock"></i>
                                    Sudah Final
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    $(document).ready(function () {
        var csrfName = '<?= csrf_token() ?>';
        var hitungUrl = '<?= base_url('instruktur/penilaian/hitung-nilai') ?>';
        var kelasPesertaId = '<?= esc($peserta['kelas_peserta_id']) ?>';
        var isFinal = <?= $isFinal ? 'true' : 'false' ?>;

        function setNilai(id, value) {
            var v = (value === null || value === undefined || value === '') ? '' : Number(value).toFixed(2);
            $('#' + id).val(v);
        }

        function hitungNilai() {
            if (isFinal) {
                return;
            }

            var payload = {
                kelas_peserta_id: kelasPesertaId,
                lari: $('#lari').val(),
                pull_up: $('#pull_up').val(),
                chinning: $('#chinning').val(),
                sit_up: $('#sit_up').val(),
                push_up: $('#push_up').val(),
                shuttle_run: $('#shuttle_run').val(),
                renang: $('#renang').val()
            };
            payload[csrfName] = $('input[name="' + csrfName + '"]').val();

            $.ajax({
                url: hitungUrl,
                type: 'POST',
                dataType: 'json',
                data: payload
            }).done(function (res) {
                if (res && res.csrf) {
                    // perbarui token CSRF agar submit form tetap valid
                    $('input[name="' + csrfName + '"]').val(res.csrf);
                }

                if (res && res.success && res.nilai) {
                    var n = res.nilai;
                    setNilai('nilai_lari', n.nilai_lari);
                    setNilai('nilai_pull_up', n.nilai_pull_up);
                    setNilai('nilai_chinning', n.nilai_chinning);
                    setNilai('nilai_sit_up', n.nilai_sit_up);
                    setNilai('nilai_push_up', n.nilai_push_up);
                    setNilai('nilai_shuttle_run', n.nilai_shuttle_run);
                    setNilai('nilai_jasmani_b', n.nilai_jasmani_b);
                    setNilai('nilai_jasmani_a_jasmani_b', n.nilai_jasmani_a_jasmani_b);
                    setNilai('nilai_renang', n.nilai_renang);
                    setNilai('nilai_akhir', n.nilai_akhir);
                }
            });
        }

        var timer = null;
        $('.hasil-input').on('keyup change', function () {
            clearTimeout(timer);
            timer = setTimeout(hitungNilai, 350);
        });

        <?php if ($isFinal): ?>
            $('#formPenilaian').find('input, select, textarea, button[type="submit"]').prop('disabled', true);
        <?php endif; ?>
    });
</script>

<?= $this->endSection() ?>
