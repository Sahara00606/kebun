<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Daftar Kebun</h6>
        <a href="<?= base_url('kebun/tambah') ?>" class="btn btn-success btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Tambah Kebun
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Kebun</th>
                    <th>Nama Kebun</th>
                    <th>Lokasi</th>
                    <th>Luas Lahan (Ha)</th>
                    <th>Tahun Tanam</th>
                    <th>Keterangan</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kebun)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada data kebun.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($kebun as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['kode_kebun']) ?></td>
                            <td><?= esc($row['nama_kebun']) ?></td>
                            <td><?= esc($row['lokasi']) ?></td>
                            <td><?= number_format($row['luas_lahan'], 2) ?></td>
                            <td><?= esc($row['tahun_tanam']) ?></td>
                            <td><?= esc($row['keterangan']) ?></td>
                            <td>
                                <a href="<?= base_url('kebun/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="<?= base_url('kebun/hapus/' . $row['id']) ?>" class="btn btn-danger btn-sm"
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
