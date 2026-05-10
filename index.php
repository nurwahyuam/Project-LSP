<?php
/**
 * File     : index.php
 * Fungsi   : Entry point utama aplikasi.
 *            Halaman daftar pegawai (Read - CRUD).
 *            Menginisialisasi controller dan memanggil aksi yang sesuai.
 */

// Mulai session untuk flash message
session_start();

// Autoload controller dan dependency-nya
require_once __DIR__ . '/app/controllers/PegawaiController.php';

// Inisialisasi controller dan jalankan aksi index (daftar pegawai)
$controller = new PegawaiController();
$controller->index();
