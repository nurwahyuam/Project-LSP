<!DOCTYPE html>
<!--
    File     : app/views/layouts/header.php
    Fungsi   : Template header yang digunakan oleh semua halaman.
               Berisi: meta tags, CSS imports, navigasi utama.
               Variabel yang harus tersedia saat di-include:
               - $pageTitle (string): judul halaman
-->
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Manajemen Data Pegawai">
    <meta name="author" content="SIMDA Project">

    <title><?= htmlspecialchars($pageTitle ?? 'SIMDA') ?> | SIMDA</title>

    <!-- Bootstrap 5 CSS - Framework UI responsif -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons - Library ikon vektor -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS Aplikasi -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ============================================================
     NAVIGASI UTAMA (Sidebar + Topbar)
     Menggunakan Bootstrap Navbar untuk responsivitas
     ============================================================ -->
<nav class="navbar px-5 navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container-fluid">

        <!-- Brand / Logo -->
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-people-fill me-2"></i>SIMDA
        </a>

        <!-- Toggle button untuk mobile -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu navigasi -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-2">

                <li class="nav-item">
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'dashboard.php') ? 'active' : '' ?>"
                       href="dashboard.php">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : '' ?>"
                       href="index.php">
                        <i class="bi bi-table me-1"></i>Data Pegawai
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'create.php') ? 'active' : '' ?>"
                       href="create.php">
                        <i class="bi bi-person-plus-fill me-1"></i>Tambah Pegawai
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Kontainer utama konten halaman -->
<div class="container-fluid py-4 px-4">
