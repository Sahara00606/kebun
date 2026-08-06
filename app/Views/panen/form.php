<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card p-4" style="max-width: 700px;">
    <h6 class="mb-3"><?= $panen ? 'Edit' : 'Tambah' ?> Data Hasil Panen</h6>

    <form action="<?= $panen ? base_url('panen/update/' . $panen['id']) : base_url('panen/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <?php if (! empty($panen['id'])): ?>
            <input type="hidden" name="id" value="<?= esc($panen['id']) ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Kebun</label>
            <select name="kebun_id" class="form-select" required>
                <option value="">-- Pilih Kebun --</option>
                <?php foreach ($listKebun as $k): ?>
                    <option value="<?= $k['id'] ?>"
                        <?= old('kebun_id', $panen['kebun_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                        <?= esc($k['nama_kebun']) ?> (<?= esc($k['kode_kebun']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Blok Kebun</label>
            <select name="blok_id" class="form-select" required>
                <option value="">-- Pilih Blok --</option>
                <?php foreach ($listBlok as $b): ?>
                    <option value="<?= $b['id'] ?>"
                        <?= old('blok_id', $panen['blok_id'] ?? '') == $b['id'] ? 'selected' : '' ?>>
                        <?= esc($b['nama_blok']) ?> (<?= esc($b['kode_blok']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah Panen (Kg)</label>
            <input type="number" step="0.01" name="jumlah_panen" class="form-control"
                   value="<?= old('jumlah_panen', $panen['jumlah_panen'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Panen</label>
            <input type="date" name="tanggal_panen" class="form-control"
                   value="<?= old('tanggal_panen', $panen['tanggal_panen'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
        </button>
        <a href="<?= base_url('panen') ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?= $this->endSection() ?>
