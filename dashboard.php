<?php
/**
 * File     : dashboard.php
 * Fungsi   : Halaman dashboard utama yang menampilkan
 *            statistik dan grafik data pegawai.
 */

session_start();
require_once __DIR__ . '/app/controllers/DashboardController.php';

$controller = new DashboardController();
$controller->index();
