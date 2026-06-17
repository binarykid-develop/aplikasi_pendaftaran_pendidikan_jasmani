<?= $this->extend('instruktur/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">

    <div class="row">

        <div class="col-md-6 offset-md-3 mt-5">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">

                        <i class="ti-calendar"></i>
                        Pilih Periode Penilaian

                    </h4>

                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        <?php if (!empty($peserta['foto'])): ?>

                            <img src="<?= base_url('uploads/peserta/' . $peserta['foto']) ?>" width="100" height="100"
                                class="rounded-circle mb-3" style="object-fit:cover;">

                        <?php endif; ?>

                        <h4>
                            <?= esc($peserta['nama_lengkap']) ?>
                        </h4>

                        <p class="text-muted">
                            <?= esc($peserta['hari']) ?>
                            |
                            <?= esc($peserta['lokasi']) ?>
                        </p>

                    </div>

                    <form action="<?= base_url('instruktur/penilaian/input/' . $peserta['kelas_peserta_id']) ?>"
                        method="GET">

                        <div class="form-group">

                            <label>
                                Bulan
                            </label>

                            <select name="bulan" class="form-control" required>

                                <?php
                                $bulan = [
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember'
                                ];
                                ?>

                                <?php foreach ($bulan as $key => $val): ?>

                                    <option value="<?= $key ?>">
                                        <?= $val ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="form-group">

                            <label>
                                Tahun
                            </label>

                            <select name="tahun" class="form-control" required>

                                <?php
                                $tahunSekarang = date('Y');

                                for ($i = $tahunSekarang - 1; $i <= $tahunSekarang + 2; $i++):
                                    ?>

                                    <option value="<?= $i ?>">
                                        <?= $i ?>
                                    </option>

                                <?php endfor; ?>

                            </select>

                        </div>

                        <button type="submit" class="btn btn-primary btn-block">

                            <i class="ti-arrow-right"></i>
                            Lanjut Input Penilaian

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>