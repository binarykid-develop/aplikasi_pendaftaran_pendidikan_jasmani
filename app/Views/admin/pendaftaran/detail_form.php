<div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="card-title"><i class="fa fa-info-circle"></i> Detail Pendaftaran</h4>
        <button type="button" class="btn btn-secondary btn-sm" onclick="_btnBack()">
            <i class="fa fa-arrow-left"></i> Kembali
        </button>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-4 text-center mb-3">
            <?php if (!empty($pendaftaran['foto'])): ?>
                <img src="<?= base_url('uploads/pendaftaran/' . $pendaftaran['foto']) ?>" 
                     alt="Foto Peserta" class="img-fluid rounded shadow" style="max-height: 350px;">
            <?php else: ?>
                <img src="<?= base_url('assets-admin/images/author/avatar.png') ?>" 
                     alt="No Photo" class="img-fluid rounded shadow" style="max-height: 350px;">
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <table class="table table-bordered">
                <tr>
                    <td width="180"><strong><i class="fa fa-user"></i> Nama Lengkap</strong></td>
                    <td><?= esc($pendaftaran['nama_lengkap']) ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-envelope"></i> Email</strong></td>
                    <td><?= esc($pendaftaran['email']) ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-phone"></i> No. Telepon/WA</strong></td>
                    <td><?= esc($pendaftaran['no_telepon']) ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-phone"></i> No. Telepon Wali</strong></td>
                    <td><?= esc($pendaftaran['no_telepon_wali_murid'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-birthday-cake"></i> Tanggal Lahir</strong></td>
                    <td><?= date('d F Y', strtotime($pendaftaran['tanggal_lahir'])) ?> 
                        <span class="badge badge-info"><?= date_diff(date_create($pendaftaran['tanggal_lahir']), date_create('today'))->y ?> tahun</span>
                    </td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-venus-mars"></i> Jenis Kelamin</strong></td>
                    <td><?= $pendaftaran['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-map-marker-alt"></i> Alamat</strong></td>
                    <td><?= nl2br(esc($pendaftaran['alamat'])) ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-medkit"></i> Riwayat Penyakit</strong></td>
                    <td><?= !empty($pendaftaran['catatan_riwayat_penyakit']) ? nl2br(esc($pendaftaran['catatan_riwayat_penyakit'])) : '-' ?></td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-calendar"></i> Tanggal Daftar</strong></td>
                    <td><?= date('d F Y H:i', strtotime($pendaftaran['created_at'])) ?> WIB</td>
                </tr>
                <tr>
                    <td><strong><i class="fa fa-info-circle"></i> Status</strong></td>
                    <td>
                        <?php if ($pendaftaran['status_verifikasi'] == 'pending'): ?>
                            <span class="badge badge-warning"><i class="fa fa-clock"></i> Menunggu Verifikasi</span>
                        <?php elseif ($pendaftaran['status_verifikasi'] == 'disetujui'): ?>
                            <span class="badge badge-success"><i class="fa fa-check-circle"></i> Disetujui</span>
                        <?php else: ?>
                            <span class="badge badge-danger"><i class="fa fa-times-circle"></i> Ditolak</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if (!empty($pendaftaran['catatan_admin'])): ?>
                <tr>
                    <td><strong><i class="fa fa-comment"></i> Catatan Admin</strong></td>
                    <td><?= nl2br(esc($pendaftaran['catatan_admin'])) ?></td>
                </tr>
                <?php endif; ?>
            </table>

            <?php if ($pendaftaran['status_verifikasi'] == 'pending'): ?>
            <div class="mt-3 text-right">
                <button type="button" class="btn btn-success" onclick="_btnSetujui('<?= $pendaftaran['id'] ?>', '<?= esc($pendaftaran['nama_lengkap']) ?>')">
                    <i class="fa fa-check"></i> Setujui Pendaftaran
                </button>
                <button type="button" class="btn btn-danger" onclick="_btnTolak('<?= $pendaftaran['id'] ?>', '<?= esc($pendaftaran['nama_lengkap']) ?>')">
                    <i class="fa fa-times"></i> Tolak Pendaftaran
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
