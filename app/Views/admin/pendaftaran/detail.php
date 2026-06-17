<div class="row">
    <div class="col-md-4 text-center">
        <?php if (!empty($pendaftaran['foto'])): ?>
            <img src="<?= base_url('uploads/pendaftaran/' . $pendaftaran['foto']) ?>" 
                 alt="Foto Peserta" class="img-fluid rounded" style="max-height: 300px;">
        <?php else: ?>
            <img src="<?= base_url('assets-admin/images/author/avatar.png') ?>" 
                 alt="No Photo" class="img-fluid rounded" style="max-height: 300px;">
        <?php endif; ?>
    </div>
    <div class="col-md-8">
        <table class="table table-borderless">
            <tr>
                <td width="150"><strong>Nama Lengkap</strong></td>
                <td>: <?= esc($pendaftaran['nama_lengkap']) ?></td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td>: <?= esc($pendaftaran['email']) ?></td>
            </tr>
            <tr>
                <td><strong>No. Telepon</strong></td>
                <td>: <?= esc($pendaftaran['no_telepon']) ?></td>
            </tr>
            <tr>
                <td><strong>No. Telepon Wali</strong></td>
                <td>: <?= esc($pendaftaran['no_telepon_wali_murid'] ?? '-') ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal Lahir</strong></td>
                <td>: <?= date('d F Y', strtotime($pendaftaran['tanggal_lahir'])) ?> 
                    (<?= date_diff(date_create($pendaftaran['tanggal_lahir']), date_create('today'))->y ?> tahun)
                </td>
            </tr>
            <tr>
                <td><strong>Jenis Kelamin</strong></td>
                <td>: <?= $pendaftaran['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>: <?= nl2br(esc($pendaftaran['alamat'])) ?></td>
            </tr>
            <tr>
                <td><strong>Riwayat Penyakit</strong></td>
                <td>: <?= !empty($pendaftaran['catatan_riwayat_penyakit']) ? nl2br(esc($pendaftaran['catatan_riwayat_penyakit'])) : '-' ?></td>
            </tr>
            <tr>
                <td><strong>Tanggal Daftar</strong></td>
                <td>: <?= date('d F Y H:i', strtotime($pendaftaran['created_at'])) ?> WIB</td>
            </tr>
            <tr>
                <td><strong>Status</strong></td>
                <td>: 
                    <?php if ($pendaftaran['status_verifikasi'] == 'pending'): ?>
                        <span class="badge badge-warning">Menunggu Verifikasi</span>
                    <?php elseif ($pendaftaran['status_verifikasi'] == 'disetujui'): ?>
                        <span class="badge badge-success">Disetujui</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Ditolak</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php if (!empty($pendaftaran['catatan_admin'])): ?>
            <tr>
                <td><strong>Catatan Admin</strong></td>
                <td>: <?= nl2br(esc($pendaftaran['catatan_admin'])) ?></td>
            </tr>
            <?php endif; ?>
        </table>

        <?php if ($pendaftaran['status_verifikasi'] == 'pending'): ?>
        <div class="mt-3">
            <button type="button" class="btn btn-success" onclick="setujui(<?= $pendaftaran['id'] ?>)">
                <i class="fa fa-check"></i> Setujui Pendaftaran
            </button>
            <button type="button" class="btn btn-danger" onclick="tolak(<?= $pendaftaran['id'] ?>)">
                <i class="fa fa-times"></i> Tolak Pendaftaran
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>
