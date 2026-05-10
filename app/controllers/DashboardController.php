<?php
/**
 * File     : app/controllers/DashboardController.php
 * Fungsi   : Controller untuk halaman dashboard yang menampilkan
 *            statistik data pegawai dalam bentuk grafik Chart.js.
 *            Data statistik diambil dari model dan dikonversi ke
 *            format JSON untuk dikonsumsi oleh Chart.js di frontend.
 */

require_once __DIR__ . '/../models/PegawaiModel.php';

class DashboardController
{
    private PegawaiModel $model;

    public function __construct()
    {
        $this->model = new PegawaiModel();
    }

    /**
     * Menampilkan halaman dashboard dengan 3 grafik:
     * 1. Grafik Donut - Perbandingan jenis kelamin
     * 2. Grafik Bar   - Distribusi pendidikan terakhir
     * 3. Grafik Bar   - Kelompok usia pegawai
     */
    public function index(): void
    {
        // Ambil data statistik dari model
        $genderData    = $this->model->countByGender();
        $eduData       = $this->model->countByEducation();
        $ageData       = $this->model->countByAgeGroup();
        $totalPegawai  = $this->model->countAll();

        // Siapkan data gender untuk Chart.js (format JSON)
        $genderLabels = ['Laki-laki', 'Perempuan'];
        $genderValues = [$genderData['L'], $genderData['P']];

        // Siapkan data pendidikan untuk Chart.js
        $eduLabels = array_keys($eduData);
        $eduValues = array_values($eduData);

        // Siapkan data usia untuk Chart.js
        $ageLabels = array_keys($ageData);
        $ageValues = array_values($ageData);

        // Konversi ke JSON (akan dipakai oleh JavaScript di view)
        $genderJSON = json_encode([
            'labels' => $genderLabels,
            'data'   => $genderValues,
        ]);

        $eduJSON = json_encode([
            'labels' => $eduLabels,
            'data'   => $eduValues,
        ]);

        $ageJSON = json_encode([
            'labels' => $ageLabels,
            'data'   => $ageValues,
        ]);

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
