<?php
/**
 * File     : delete.php
 * Fungsi   : Endpoint penghapusan data pegawai.
 *            HANYA menerima request POST (keamanan: tidak bisa dipanggil via URL).
 *            Data dihapus hanya setelah konfirmasi SweetAlert di sisi client.
 *
 * Keamanan:
 * - Hanya method POST yang diterima
 * - ID di-cast ke integer untuk mencegah SQL Injection tambahan
 * - Controller memverifikasi keberadaan data sebelum menghapus
 */

session_start();
require_once __DIR__ . '/app/controllers/PegawaiController.php';

// Tolak request selain POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Ambil dan validasi ID
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$controller = new PegawaiController();
$controller->destroy($id);
