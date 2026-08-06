<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat p-3" style="background:#2f5233;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Kebun</small>
                    <h3 class="mb-0"><?= $totalKebun ?></h3>
                </div>
                <i class="fa-solid fa-seedling fa-2x"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-3" style="background:#4c7a4f;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Luas Lahan</small>
                    <h3 class="mb-0"><?= number_format($totalLuas, 2) ?> Ha</h3>
                </div>
                <i class="fa-solid fa-map fa-2x"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat p-3" style="background:#7a9c5e;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Produksi Bulan Ini</small>
                    <h3 class="mb-0"><?= number_format($totalProduksiBulanIni, 2) ?> Kg</h3>
                </div>
                <i class="fa-solid fa-wheat-awn fa-2x"></i>
            </div>
        </div>
    </div>
</div>

<div class="card p-4">
    <h6 class="mb-3">Grafik Hasil Panen (6 Bulan Terakhir)</h6>
    <canvas id="chartPanen" height="90"></canvas>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('chartPanen');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labelGrafik) ?>,
            datasets: [{
                label: 'Total Panen (Kg)',
                data: <?= json_encode($dataGrafik) ?>,
                backgroundColor: '#4c7a4f',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
<?= $this->endSection() ?>
