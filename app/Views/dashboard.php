<?= $this->extend('layouts/main'); ?>
<?= $this->section('content'); ?>

<style>
    /* Warna modern */
    .dashboard-title {
        font-weight: 800;
        color: #2c3e50;
    }

    .modern-card {
        border-radius: 18px;
        transition: 0.3s;
        border: none;
    }

    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .modern-icon {
        font-size: 42px;
        opacity: 0.3;
    }

    /* Gradient Header */
    .card-header-modern {
        background: linear-gradient(90deg, #4e73df, #6f42c1);
        color: white !important;
        border-radius: 18px 18px 0 0 !important;
    }

    .card-header-success {
        background: linear-gradient(90deg, #1cc88a, #17a673);
        color: white !important;
        border-radius: 18px 18px 0 0 !important;
    }

    /* Chart smooth shadow */
    #servisChart {
        max-height: 280px;
    }
</style>

<h1 class="h3 mb-4 dashboard-title">📊 Dashboard Bengkel Modern</h1>

<div class="row">

    <!-- Total Pelanggan -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card modern-card shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-primary text-uppercase mb-1">Total Pelanggan</h6>
                    <h3 class="font-weight-bold"><?= $total_pelanggan ?></h3>
                </div>
                <i class="fas fa-users modern-icon text-primary"></i>
            </div>
        </div>
    </div>

    <!-- Total Suku Cadang -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card modern-card shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-success text-uppercase mb-1">Total Suku Cadang</h6>
                    <h3 class="font-weight-bold"><?= $total_suku_cadang ?></h3>
                </div>
                <i class="fas fa-tools modern-icon text-success"></i>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card modern-card shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-warning text-uppercase mb-1">Total Transaksi</h6>
                    <h3 class="font-weight-bold"><?= $total_transaksi ?></h3>
                </div>
                <i class="fas fa-shopping-cart modern-icon text-warning"></i>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <!-- Grafik -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow modern-card mb-4">
            <div class="card-header card-header-modern py-3">
                <h6 class="m-0 font-weight-bold">Grafik Servis Mingguan</h6>
            </div>
            <div class="card-body">
                <canvas id="servisChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow modern-card mb-4">
            <div class="card-header card-header-success py-3">
                <h6 class="m-0 font-weight-bold">Servis Terbaru</h6>
            </div>
            <div class="card-body">
                <p class="text-muted"><i>Data akan tampil dari database nanti...</i></p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let dataServis = <?= json_encode($servis_mingguan) ?>;

new Chart(document.getElementById("servisChart"), {
    type: 'line',
    data: {
        labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
        datasets: [{
            label: "Servis",
            data: dataServis,
            borderColor: "#4e73df",
            backgroundColor: "rgba(78,115,223,0.18)",
            borderWidth: 3,
            tension: 0.45,
            pointRadius: 4,
            pointBackgroundColor: "#4e73df"
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true },
            x: { grid: { display: false } }
        }
    }
});
</script>

<?= $this->endSection(); ?>
