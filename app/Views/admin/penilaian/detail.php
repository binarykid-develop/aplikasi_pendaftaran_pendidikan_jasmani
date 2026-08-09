<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('content') ?>

<?php
    $status = $penilaian['status'] ?? 'draft';
    $isDraft = $status === 'draft';
    $isLaki = strtoupper(substr((string) ($penilaian['jenis_kelamin'] ?? ''), 0, 1)) === 'L';
    $nilai = static function (array $row, string $field): string {
        if (!isset($row[$field]) || $row[$field] === '' || $row[$field] === null) {
            return '-';
        }

        return number_format((float) $row[$field], 2, ',', '.');
    };
    $grade = \App\Models\PenilaianModel::gradeFromNilai((float) ($penilaian['nilai_akhir'] ?? 0));
    $lampiran = $penilaian['lampiran'] ?? null;
    $lampiranUrl = $lampiran ? base_url('uploads/penilaian/' . $lampiran) : null;
?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div>
                            <h4 class="header-title mb-1">Detail Penilaian Bulanan</h4>
                            <p class="text-muted mb-0">
                                <?= esc($nama_bulan ?? '') ?> <?= esc($penilaian['tahun'] ?? '') ?>
                            </p>
                        </div>
                        <span class="badge badge-<?= $isDraft ? 'warning' : 'success' ?> p-2">
                            <?= ucfirst(esc($status)) ?>
                        </span>
                    </div>

                    <?php foreach (['success' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $key => $class): ?>
                        <?php if (session()->getFlashdata($key)): ?>
                            <div class="alert alert-<?= $class ?> alert-dismissible fade show" role="alert">
                                <?= esc(session()->getFlashdata($key)) ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <h5 class="mb-3">Peserta</h5>
                                <p class="mb-1"><strong><?= esc($penilaian['nama_peserta'] ?? '-') ?></strong></p>
                                <p class="mb-1"><?= esc($penilaian['email_peserta'] ?? '-') ?></p>
                                <p class="mb-0"><?= esc($penilaian['no_telepon_peserta'] ?? '-') ?></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <h5 class="mb-3">Kelas</h5>
                                <p class="mb-1"><strong><?= esc($penilaian['nama_paket'] ?? '-') ?></strong></p>
                                <p class="mb-1">Lokasi: <?= esc($penilaian['lokasi_pelatihan'] ?? '-') ?></p>
                                <p class="mb-1">Jadwal: <?= esc($penilaian['hari'] ?? '-') ?>, <?= esc($penilaian['jam_mulai'] ?? '-') ?> - <?= esc($penilaian['jam_selesai'] ?? '-') ?></p>
                                <p class="mb-0">Instruktur: <?= esc($penilaian['nama_instruktur'] ?? '-') ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Komponen</th>
                                    <th>Hasil</th>
                                    <th>Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Lari 12 Menit <small class="text-muted">(tidak masuk nilai akhir)</small></td>
                                    <td><?= $nilai($penilaian, 'lari') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_lari') ?></td>
                                </tr>
                                <?php if ($isLaki): ?>
                                <tr>
                                    <td>Pull Up</td>
                                    <td><?= $nilai($penilaian, 'pull_up') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_pull_up') ?></td>
                                </tr>
                                <?php else: ?>
                                <tr>
                                    <td>Chinning</td>
                                    <td><?= $nilai($penilaian, 'chinning') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_chinning') ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td>Sit Up</td>
                                    <td><?= $nilai($penilaian, 'sit_up') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_sit_up') ?></td>
                                </tr>
                                <tr>
                                    <td>Push Up</td>
                                    <td><?= $nilai($penilaian, 'push_up') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_push_up') ?></td>
                                </tr>
                                <tr>
                                    <td>Shuttle Run</td>
                                    <td><?= $nilai($penilaian, 'shuttle_run') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_shuttle_run') ?></td>
                                </tr>
                                <tr>
                                    <td>Renang 25m</td>
                                    <td><?= $nilai($penilaian, 'renang') ?></td>
                                    <td><?= $nilai($penilaian, 'nilai_renang') ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block">Nilai Jasmani B</small>
                                <strong><?= $nilai($penilaian, 'nilai_jasmani_b') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block">Nilai Jasmani A &amp; B</small>
                                <strong><?= $nilai($penilaian, 'nilai_jasmani_a_jasmani_b') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block">Nilai Akhir</small>
                                <strong><?= $nilai($penilaian, 'nilai_akhir') ?></strong>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted d-block">Grade</small>
                                <strong><?= esc($grade) ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded p-3 mb-3">
                        <h5>Catatan Instruktur</h5>
                        <p class="mb-0"><?= nl2br(esc($penilaian['catatan_instruktur'] ?? '-')) ?></p>
                    </div>

                    <div class="border rounded p-3 mb-4">
                        <h5>Lampiran</h5>
                        <?php if ($lampiranUrl): ?>
                            <a href="<?= esc($lampiranUrl) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                                <i class="ti-download"></i>
                                Lihat Lampiran
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Tidak ada lampiran</span>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap">
                        <a href="<?= base_url($isDraft ? 'admin/penilaian' : 'admin/penilaian/final') ?>" class="btn btn-secondary">
                            <i class="ti-arrow-left"></i>
                            Kembali
                        </a>

                        <?php if ($isDraft && bisa_kelola_penilaian()): ?>
                            <form action="<?= base_url('admin/penilaian/finalisasi/' . $penilaian['id']) ?>" method="POST" id="formFinalisasi">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-success">
                                    <i class="ti-check"></i>
                                    Finalisasi Penilaian
                                </button>
                            </form>
                        <?php endif; ?>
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
    $('#formFinalisasi').on('submit', function(e) {
        e.preventDefault();
        const form = this;

        Swal.fire({
            title: 'Finalisasi Penilaian?',
            text: 'Setelah final, instruktur tidak bisa mengedit penilaian ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Finalisasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
