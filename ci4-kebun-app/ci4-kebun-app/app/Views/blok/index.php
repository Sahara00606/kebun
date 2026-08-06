<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Daftar Blok Kebun</h6>
        <a href="<?= base_url('blok/tambah') ?>" class="btn btn-success btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Tambah Blok
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Blok</th>
                    <th>Nama Blok</th>
                    <th>Kebun</th>
                    <th>Luas Blok (Ha)</th>
                    <th>Jumlah Pohon</th>
                    <th>Status</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($blok)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada data blok kebun.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($blok as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['kode_blok']) ?></td>
                            <td><?= esc($row['nama_blok']) ?></td>
                            <td><?= esc($row['nama_kebun']) ?></td>
                            <td><?= number_format($row['luas_blok'], 2) ?></td>
                            <td><?= esc($row['jumlah_pohon']) ?></td>
                            <td>
                                <?php
                                    $badge = match($row['status_blok']) {
                                        'Aktif' => 'success',
                                        'Tidak Aktif' => 'danger',
                                        'Replanting' => 'warning',
                                        default => 'secondary',
                                    };
                                ?>
                                <span class="badge bg-<?= $badge ?>"><?= esc($row['status_blok']) ?></span>
                            </td>
                            <td>
                                <a href="<?= base_url('blok/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="<?= base_url('blok/hapus/' . $row['id']) ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
