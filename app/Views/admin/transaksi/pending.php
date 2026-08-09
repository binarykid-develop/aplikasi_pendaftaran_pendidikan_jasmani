<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">Transaksi Menunggu Verifikasi</h4>
                    <p class="text-muted mb-3">Daftar transaksi pembelian paket yang menunggu verifikasi pembayaran</p>
                    
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-bordered" id="dataTablePending">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Transaksi</th>
                                    <th>Nama Peserta</th>
                                    <th>Email</th>
                                    <th>Paket</th>
                                    <th>Lokasi Dipilih</th>
                                    <th>Total Bayar</th>
                                    <th>Tanggal Upload</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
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
                                            <td><?= date('d M Y H:i', strtotime($item['tanggal_upload_bukti'])) ?></td>
                                            <td>
                                                <span class="badge badge-warning">Menunggu Verifikasi</span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-info" 
                                                        onclick="lihatBukti('<?= esc($item['bukti_pembayaran']) ?>')" 
                                                        title="Lihat Bukti">
                                                    <i class="ti-image"></i>
                                                </button>
                                                <?php if (bisa_kelola_transaksi()): ?>
                                                <button type="button" class="btn btn-sm btn-success" 
                                                        onclick="verifikasi(<?= $item['id'] ?>, '<?= esc($item['kode_transaksi']) ?>')" 
                                                        title="Verifikasi">
                                                    <i class="ti-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        onclick="tolak(<?= $item['id'] ?>, '<?= esc($item['kode_transaksi']) ?>')" 
                                                        title="Tolak">
                                                    <i class="ti-close"></i>
                                                </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td class="text-center">-</td>
                                        <td class="text-center">Tidak ada transaksi yang menunggu verifikasi</td>
                                        <td></td>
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

<!-- Modal Lihat Bukti -->
<div class="modal fade" id="modalBukti" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Pembayaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="imgBukti" src="" alt="Bukti Pembayaran" class="img-fluid" style="max-height: 500px;">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#dataTablePending').DataTable({
        "order": [[7, "desc"]],
        "pageLength": 25,
        "columnDefs": [
            { "orderable": false, "targets": [9] } // Disable ordering untuk kolom Aksi
        ],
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

function lihatBukti(filename) {
    const url = '<?= base_url('uploads/bukti_pembayaran/') ?>' + filename;
    $('#imgBukti').attr('src', url);
    $('#modalBukti').modal('show');
}

function verifikasi(id, kode) {
    Swal.fire({
        title: 'Verifikasi Pembayaran?',
        html: `<p>Transaksi <strong>${kode}</strong> akan diverifikasi dan peserta akan otomatis masuk ke kelas instruktur.</p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Verifikasi',
        cancelButtonText: 'Batal',
        input: 'textarea',
        inputPlaceholder: 'Catatan (opsional)',
        inputAttributes: {
            'aria-label': 'Catatan verifikasi'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('admin/transaksi/verifikasi/') ?>' + id;
            
            const inputCatatan = document.createElement('input');
            inputCatatan.type = 'hidden';
            inputCatatan.name = 'catatan_admin';
            inputCatatan.value = result.value || '';
            
            form.appendChild(inputCatatan);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function tolak(id, kode) {
    Swal.fire({
        title: 'Tolak Pembayaran?',
        html: `<p>Transaksi <strong>${kode}</strong> akan ditolak.</p>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tolak',
        cancelButtonText: 'Batal',
        input: 'textarea',
        inputPlaceholder: 'Alasan penolakan (wajib)',
        inputAttributes: {
            'aria-label': 'Alasan penolakan'
        },
        inputValidator: (value) => {
            if (!value) {
                return 'Alasan penolakan harus diisi!'
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= base_url('admin/transaksi/tolak/') ?>' + id;
            
            const inputCatatan = document.createElement('input');
            inputCatatan.type = 'hidden';
            inputCatatan.name = 'catatan_admin';
            inputCatatan.value = result.value;
            
            form.appendChild(inputCatatan);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
<?= $this->endSection() ?>
