<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">

    <div class="row">

        <div class="col-12 mt-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-success text-white">

                    <h4 class="mb-0">
                        <i class="ti-user"></i>
                        Daftar Peserta Aktif
                        <?php if (!empty($lokasi_instruktur)): ?>
                            <span class="badge badge-light ml-2">Lokasi: <?= esc($lokasi_instruktur) ?></span>
                        <?php endif; ?>
                    </h4>

                </div>

                <div class="card-body">

                    <div class="row">

                        <?php if (!empty($peserta_list)): ?>

                            <?php foreach ($peserta_list as $row): ?>

                                <div class="col-md-4 mb-4">

                                    <div class="card border h-100">

                                        <div class="card-body text-center">

                                            <?php if (!empty($row['foto'])): ?>

                                                <img src="<?= base_url('uploads/pendaftaran/' . $row['foto']) ?>" width="90" height="90"
                                                    class="rounded-circle mb-3" style="object-fit:cover;">

                                            <?php else: ?>

                                                <img src="<?= base_url('assets-admin/images/author/avatar.png') ?>" width="90"
                                                    height="90" class="rounded-circle mb-3">

                                            <?php endif; ?>

                                            <h5><?= esc($row['nama_lengkap']) ?></h5>
                                            <small><?= esc($row['email']) ?></small>

                                            <?php if (!empty($row['penilaian_id'])): ?>
                                                <?php $isFinal = ($row['status_penilaian'] ?? '') === 'final'; ?>

                                                <div class="mt-2">

                                                    <span class="badge badge-<?= $isFinal ? 'success' : 'warning' ?>">

                                                        <i class="ti-write"></i>
                                                        <?= $isFinal ? 'Final' : 'Draft' ?>

                                                    </span>

                                                    <br>

                                                    <small class="text-muted">

                                                        <?= $row['bulan'] ?>/
                                                        <?= $row['tahun'] ?>

                                                        -
                                                        Status:
                                                        <?= ucfirst($row['status_penilaian']) ?>
                                                        <?php if ($row['nilai_akhir'] !== null): ?>
                                                            <br>
                                                            Nilai Akhir:
                                                            <?= number_format((float) $row['nilai_akhir'], 2, ',', '.') ?>
                                                        <?php endif; ?>

                                                    </small>

                                                </div>

                                            <?php else: ?>

                                                <div class="mt-2">

                                                    <span class="badge badge-danger">

                                                        Belum Dinilai

                                                    </span>

                                                </div>

                                            <?php endif; ?>

                                            <a href="<?= base_url('instruktur/penilaian/pilih-periode/' . $row['kelas_peserta_id']) ?>"
                                                class="btn btn-<?= !empty($row['penilaian_id']) && ($row['status_penilaian'] ?? '') === 'final' ? 'info' : 'success' ?> btn-block">

                                                <i class="ti-<?= !empty($row['penilaian_id']) && ($row['status_penilaian'] ?? '') === 'final' ? 'eye' : 'pencil-alt' ?>"></i>
                                                <?= !empty($row['penilaian_id']) && ($row['status_penilaian'] ?? '') === 'final' ? 'Lihat Penilaian' : 'Input Penilaian' ?>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="col-12">

                                <div class="alert alert-info">

                                    Tidak ada peserta aktif.

                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>
