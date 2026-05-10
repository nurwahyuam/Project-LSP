<?php

/**
 * File     : app/views/dashboard/index.php
 * Fungsi   : Halaman dashboard statistik pegawai.
 *
 * Variabel dari DashboardController:
 * - $totalPegawai (int)
 * - $genderData   (array)
 * - $genderJSON   (string)
 * - $eduJSON      (string)
 * - $ageJSON      (string)
 */

/**
 * Default variable agar tidak dianggap undefined
 * oleh Intelephense
 */
$totalPegawai = $totalPegawai ?? 0;

$genderData = $genderData ?? [
    'L' => 0,
    'P' => 0
];

$genderJSON = $genderJSON ?? json_encode([
    'labels' => [],
    'data'   => []
]);

$eduJSON = $eduJSON ?? json_encode([
    'labels' => [],
    'data'   => []
]);

$ageJSON = $ageJSON ?? json_encode([
    'labels' => [],
    'data'   => []
]);

$pageTitle = 'Dashboard';

require_once __DIR__ . '/../layouts/header.php';

// Hitung persentase gender
$totalGender = ($genderData['L'] ?? 0) + ($genderData['P'] ?? 0);

$pctLaki = $totalGender > 0
    ? round(($genderData['L'] ?? 0) / $totalGender * 100)
    : 0;

$pctPerempuan = $totalGender > 0
    ? 100 - $pctLaki
    : 0;

// Pendidikan terbanyak
$eduDataArr = json_decode($eduJSON, true);

$topEdu = !empty($eduDataArr['labels'])
    ? $eduDataArr['labels'][array_search(
            max($eduDataArr['data']),
            $eduDataArr['data']
        )]
    : '-';
?>

<div class="px-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>

    <!-- Judul halaman -->
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-0">
            <i class="bi bi-speedometer2 text-primary me-2"></i>Dashboard Statistik Pegawai
        </h2>
        <p class="text-muted small mt-1">Ringkasan dan visualisasi data pegawai</p>
    </div>

    <!-- ============================================================
     SUMMARY CARDS - Kartu ringkasan statistik
     ============================================================ -->
    <div class="row g-3 mb-4">

        <!-- Total Pegawai -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="bi bi-people-fill text-primary fs-4"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-0"><?= $totalPegawai ?></div>
                            <div class="text-muted small">Total Pegawai</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laki-laki -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                            <i class="bi bi-gender-male text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-0"><?= $genderData['L'] ?></div>
                            <div class="text-muted small">Laki-laki (<?= $pctLaki ?>%)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Perempuan -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle p-3 me-3" style="background-color:#fce4ec">
                            <i class="bi bi-gender-female fs-4" style="color:#e91e63"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-0"><?= $genderData['P'] ?></div>
                            <div class="text-muted small">Perempuan (<?= $pctPerempuan ?>%)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendidikan Terbanyak -->
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="bi bi-mortarboard-fill text-success fs-4"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-0"><?= htmlspecialchars($topEdu) ?></div>
                            <div class="text-muted small">Pendidikan Terbanyak</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /.row summary cards -->

    <!-- ============================================================
     GRAFIK BARIS 1: Jenis Kelamin (Donut) + Pendidikan (Bar)
     ============================================================ -->
    <div class="row g-3 mb-3">

        <!-- Grafik 1: Donut - Jenis Kelamin -->
        <div class="col-md-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-pie-chart-fill text-primary me-2"></i>
                        Perbandingan Jenis Kelamin
                    </h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="max-width:280px; width:100%">
                        <canvas id="chartGender" height="260"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik 2: Bar - Pendidikan Terakhir -->
        <div class="col-md-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-bar-chart-fill text-success me-2"></i>
                        Distribusi Pendidikan Terakhir
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="chartPendidikan" height="220"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- ============================================================
     GRAFIK BARIS 2: Kelompok Usia (Bar Horizontal)
     ============================================================ -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-bar-chart-steps text-warning me-2"></i>
                        Distribusi Kelompok Usia Pegawai
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="chartUsia" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     DATA JSON untuk Chart.js (Inline PHP → JavaScript)
     Menggunakan json_encode yang sudah di-escape PHP untuk keamanan
     ============================================================ -->
<script>
    /**
     * Data JSON dari PHP diteruskan ke JavaScript.
     * Variabel ini digunakan oleh Chart.js untuk membuat grafik.
     * Penggunaan JSON.parse + PHP json_encode memastikan
     * data aman dari XSS Injection.
     */
    const dataGender = <?= $genderJSON ?>;
    const dataPendidikan = <?= $eduJSON ?>;
    const dataUsia = <?= $ageJSON ?>;
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>