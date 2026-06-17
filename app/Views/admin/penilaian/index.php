<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('content') ?>

<?php
    $isDraftPage = ($status ?? 'draft') === 'draft';
    $statusLabel = $isDraftPage ? 'Draft' : 'Final';
?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div>
                            <h4 class="header-title mb-1"><?= esc($title ?? 'Validasi Penilaian') ?></h4>
                            <p class="text-muted mb-0">
                                <?= $isDraftPage ? 'Hasil input instruktur yang menunggu finalisasi admin' : 'Riwayat penilaian yang sudah difinalisasi admin' ?>
                            </p>
                        </div>
                        <span class="badge badge-<?= $isDraftPage ? 'warning' : 'success' ?> p-2">
                            <?= esc($statusLabel) ?>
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

                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-bordered" id="tablePenilaianAdmin">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Peserta</th>
                                    <th>Paket / Lokasi</th>
                                    <th>Periode</th>
                                    <th>Instruktur</th>
                                    <th>Nilai Akhir</th>
                                    <th>Status</th>
                                    <th>Update</th>
                                    <th width="14%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($penilaian)): ?>
                                    <?php foreach ($penilaian as $index => $row): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <strong><?= esc($row['nama_peserta'] ?? '-') ?></strong>
                                                <small class="text-muted d-block"><?= esc($row['email_peserta'] ?? '-') ?></small>
                                            </td>
                                            <td>
                                                <?= esc($row['nama_paket'] ?? '-') ?>
                                                <small class="text-muted d-block">
                                                    <?= esc($row['lokasi_pelatihan'] ?? '-') ?>
                                                </small>
                                            </td>
                                            <td><?= esc(($row['bulan'] ?? '-') . '/' . ($row['tahun'] ?? '-')) ?></td>
                                            <td><?= esc($row['nama_instruktur'] ?? '-') ?></td>
                                            <td>
                                                <?php if (($row['nilai_akhir'] ?? null) !== null): ?>
                                                    <strong><?= number_format((float) $row['nilai_akhir'], 2, ',', '.') ?></strong>
                                                    <small class="text-muted d-block">Grade <?= esc(\App\Models\PenilaianModel::gradeFromNilai((float) $row['nilai_akhir'])) ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= ($row['status'] ?? 'draft') === 'final' ? 'success' : 'warning' ?>">
                                                    <?= ucfirst(esc($row['status'] ?? 'draft')) ?>
                                                </span>
                                            </td>
                                            <td><?= !empty($row['updated_at']) ? date('d M Y H:i', strtotime($row['updated_at'])) : '-' ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/penilaian/detail/' . $row['id']) ?>" class="btn btn-sm btn-info" title="Detail">
                                                    <i class="ti-eye"></i>
                                                </a>
                                                <?php if (($row['status'] ?? 'draft') === 'draft'): ?>
                                                    <form action="<?= base_url('admin/penilaian/finalisasi/' . $row['id']) ?>" method="POST" class="d-inline form-finalisasi">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-sm btn-success" title="Finalisasi">
                                                            <i class="ti-check"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            Tidak ada penilaian <?= strtolower($statusLabel) ?>.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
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
    $('#tablePenilaianAdmin').DataTable({
        order: [[7, 'desc']],
        pageLength: 25,
        columnDefs: [
            { orderable: false, targets: [8] }
        ],
        language: {
            searchPlaceholder: 'Cari...',
            search: '',
            lengthMenu: 'Tampilkan _MENU_ data',
            zeroRecords: 'Data tidak ditemukan',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(filter dari _MAX_ total data)',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Selanjutnya',
                previous: 'Sebelumnya'
            }
        }
    });

    $('.form-finalisasi').on('submit', function(e) {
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
