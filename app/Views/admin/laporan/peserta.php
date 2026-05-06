<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('content') ?>
<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Laporan Peserta</h4>
                    <p class="text-muted mb-3">Rekap data peserta</p>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-bordered" id="dataTableLaporanPeserta">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No. Telepon</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                    <th>Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($peserta)): ?>
                                    <?php foreach ($peserta as $index => $item): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= esc($item['nama_lengkap']) ?></td>
                                            <td><?= esc($item['email']) ?></td>
                                            <td><?= esc($item['no_telepon']) ?></td>
                                            <td><?= esc($item['lokasi'] ?? '-') ?></td>
                                            <td>
                                                <?php if (($item['status'] ?? '') === 'aktif'): ?>
                                                    <span class="badge badge-success">Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= !empty($item['created_at']) ? date('d M Y H:i', strtotime($item['created_at'])) : '-' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td class="text-center">-</td>
                                        <td class="text-center">Tidak ada data peserta</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-center">-</td>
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
    $('#dataTableLaporanPeserta').DataTable({
        "order": [[6, "desc"]],
        "pageLength": 25,
        "language": {
            "searchPlaceholder": "Cari...",
            "search": "",
            "lengthMenu": "Tampilkan _MENU_ data",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "infoFiltered": "(filter dari _MAX_ total data)",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });
});
</script>
<?= $this->endSection() ?>
