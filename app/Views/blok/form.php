<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card p-4" style="max-width: 700px;">
    <h6 class="mb-3"><?= $blok ? 'Edit' : 'Tambah' ?> Data Blok Kebun</h6>

    <form action="<?= $blok ? base_url('blok/update/' . $blok['id']) : base_url('blok/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <?php if (! empty($blok['id'])): ?>
            <input type="hidden" name="id" value="<?= esc($blok['id']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Kebun</label>
            <select name="kebun_id" class="form-select" required>
                <option value="">-- Pilih Kebun --</option>
                <?php foreach ($listKebun as $k): ?>
                    <option value="<?= $k['id'] ?>"
                        <?= old('kebun_id', $blok['kebun_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                        <?= esc($k['nama_kebun']) ?> (<?= esc($k['kode_kebun']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kode Blok</label>
            <input type="text" name="kode_blok" class="form-control"
                   value="<?= old('kode_blok', $blok['kode_blok'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Blok</label>
            <input type="text" name="nama_blok" class="form-control"
                   value="<?= old('nama_blok', $blok['nama_blok'] ?? '') ?>" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Luas Blok (Ha)</label>
                <input type="number" step="0.01" name="luas_blok" class="form-control"
                       value="<?= old('luas_blok', $blok['luas_blok'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jumlah Pohon</label>
                <input type="number" name="jumlah_pohon" class="form-control"
                       value="<?= old('jumlah_pohon', $blok['jumlah_pohon'] ?? '') ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Blok</label>
            <?php $statusNow = old('status_blok', $blok['status_blok'] ?? 'Aktif'); ?>
            <select name="status_blok" class="form-select" required>
                <option value="Aktif" <?= $statusNow == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Tidak Aktif" <?= $statusNow == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                <option value="Replanting" <?= $statusNow == 'Replanting' ? 'selected' : '' ?>>Replanting</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
        </button>
        <a href="<?= base_url('blok') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
