<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Daftar Hasil Panen</h6>
        <a href="<?= base_url('panen/tambah') ?>" class="btn btn-success btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Tambah Data Panen
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Kebun</th>
                    <th>Kode Blok</th>
                    <th>Jumlah Panen (Kg)</th>
                    <th>Tanggal Panen</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($panen)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data hasil panen.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($panen as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['kode_kebun']) ?> - <?= esc($row['nama_kebun']) ?></td>
                            <td><?= esc($row['kode_blok']) ?> - <?= esc($row['nama_blok']) ?></td>
                            <td><?= number_format($row['jumlah_panen'], 2) ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_panen'])) ?></td>
                            <td>
                                <a href="<?= base_url('panen/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="<?= base_url('panen/hapus/' . $row['id']) ?>" class="btn btn-danger btn-sm"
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
