<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('content') ?>
<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Laporan Pembayaran</h4>
                    <p class="text-muted mb-3">Rekap transaksi pembayaran peserta</p>

                    <div class="mb-2">
                        <a href="<?= base_url('admin/laporan/pembayaran/export') ?>" class="btn btn-success">
                            <i class="fa fa-file-excel-o"></i> Export Excel
                        </a>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-bordered" id="dataTableLaporanPembayaran">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Transaksi</th>
                                    <th>Nama Peserta</th>
                                    <th>Email</th>
                                    <th>Paket</th>
                                    <th>Lokasi Dipilih</th>
                                    <th>Total Bayar</th>
                                    <th>Tanggal Transaksi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($transaksi)): ?>
                                    <?php foreach ($transaksi as $index => $item): ?>
                                        <?php $durasiLabel = ((int) ($item['durasi_bulan'] ?? 0) > 0) ? $item['durasi_bulan'] . ' bulan' : 'Sampai Tes'; ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><strong><?= esc($item['kode_transaksi']) ?></strong></td>
                                            <td><?= esc($item['nama_peserta']) ?></td>
                                            <td><?= esc($item['email']) ?></td>
                                            <td>
                                                <?= esc($item['nama_paket']) ?>
                                                <small class="text-muted d-block"><?= $durasiLabel ?></small>
                                            </td>
                                            <td>
                                                <?php if (!empty($item['lokasi_pelatihan'])): ?>
                                                    <span class="badge badge-info"><?= esc($item['lokasi_pelatihan']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Tidak dipilih</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>Rp <?= number_format($item['total_bayar'], 0, ',', '.') ?></td>
                                            <td><?= !empty($item['tanggal_transaksi']) ? date('d M Y H:i', strtotime($item['tanggal_transaksi'])) : '-' ?></td>
                                            <td>
                                                <?php if (($item['status_pembayaran'] ?? '') === 'lunas'): ?>
                                                    <span class="badge badge-success">Lunas</span>
                                                <?php elseif (($item['status_pembayaran'] ?? '') === 'ditolak'): ?>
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
                                        <td class="text-center">Tidak ada data pembayaran</td>
                                        <td></td>
                                        <td></td>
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
    $('#dataTableLaporanPembayaran').DataTable({
        "order": [[7, "desc"]],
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
