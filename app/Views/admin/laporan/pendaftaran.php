<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('content') ?>
<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Laporan Pendaftaran</h4>
                    <p class="text-muted mb-3">Rekap data pendaftaran peserta</p>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-bordered" id="dataTableLaporanPendaftaran">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No. Telepon</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($pendaftaran)): ?>
                                    <?php foreach ($pendaftaran as $index => $item): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= esc($item['nama_lengkap']) ?></td>
                                            <td><?= esc($item['email']) ?></td>
                                            <td><?= esc($item['no_telepon']) ?></td>
                                            <td><?= esc($item['lokasi'] ?? '-') ?></td>
                                            <td><?= !empty($item['created_at']) ? date('d M Y H:i', strtotime($item['created_at'])) : '-' ?></td>
                                            <td>
                                                <?php if (($item['status_verifikasi'] ?? '') === 'disetujui'): ?>
                                                    <span class="badge badge-success">Disetujui</span>
                                                <?php elseif (($item['status_verifikasi'] ?? '') === 'ditolak'): ?>
                                                    <span class="badge badge-danger">Ditolak</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td class="text-center">-</td>
                                        <td class="text-center">Tidak ada data pendaftaran</td>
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
    $('#dataTableLaporanPendaftaran').DataTable({
        "order": [[5, "desc"]],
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
