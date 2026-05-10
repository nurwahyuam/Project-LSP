<?php

/**
 * File     : app/views/pegawai/index.php
 * Fungsi   : Menampilkan tabel daftar semua pegawai.
 *
 * Variabel dari Controller:
 * - $pegawai (array)
 * - $message (array|null)
 */

/**
 * Default variable agar tidak dianggap undefined
 * oleh Intelephense VS Code
 */
$pegawai = $pegawai ?? [];
$message = $message ?? null;

$pageTitle = 'Daftar Pegawai';

require_once __DIR__ . '/../layouts/header.php';

// Label untuk ENUM jenis kelamin agar tampil lebih ramah
$labelGender = [
    'L' => 'Laki-laki',
    'P' => 'Perempuan'
];
?>

<div class="px-5">
    <!-- ============================================================
     BREADCRUMB
     ============================================================ -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Data Pegawai</li>
        </ol>
    </nav>

    <!-- ============================================================
     FLASH MESSAGE (Notifikasi sukses / error)
     Muncul hanya sekali setelah operasi CRUD
     ============================================================ -->
    <?php if ($message): ?>
        <div class="alert alert-<?= $message['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $message['type'] === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' ?> me-2"></i>
            <?= htmlspecialchars($message['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <!-- ============================================================
     HEADER HALAMAN
     ============================================================ -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0 fw-bold text-dark">
                <i class="bi bi-table text-primary me-2"></i>Data Pegawai
            </h2>
            <p class="text-muted small mb-0 mt-1">
                Total: <strong><?= count($pegawai) ?></strong> pegawai terdaftar
            </p>
        </div>
        <a href="create.php" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i>Tambah Pegawai
        </a>
    </div>

    <!-- ============================================================
     TABEL DATA PEGAWAI
     ============================================================ -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <!-- Search / Filter input (JavaScript) -->
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput"
                            class="form-control"
                            placeholder="Cari nama pegawai...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterGender" class="form-select form-select-sm">
                        <option value="">-- Semua Jenis Kelamin --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filterPendidikan" class="form-select form-select-sm">
                        <option value="">-- Semua Pendidikan --</option>
                        <?php foreach (['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'] as $pend): ?>
                            <option value="<?= $pend ?>"><?= $pend ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <?php if (empty($pegawai)): ?>
                <!-- State kosong -->
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <p class="mt-3 text-muted">Belum ada data pegawai.</p>
                    <a href="create.php" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Sekarang
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tablePegawai">
                        <thead class="table-primary">
                            <tr>
                                <th class="ps-3" style="width:50px">No</th>
                                <th>Nama Pegawai</th>
                                <th>Jenis Kelamin</th>
                                <th>Pendidikan</th>
                                <th>Tanggal Lahir</th>
                                <th>Usia</th>
                                <th class="text-center" style="width:130px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pegawai as $i => $row): ?>
                                <tr data-gender="<?= htmlspecialchars($row['jenis_kelamin']) ?>"
                                    data-pendidikan="<?= htmlspecialchars($row['pendidikan_terakhir']) ?>">
                                    <td class="ps-3 text-muted"><?= $i + 1 ?></td>
                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($row['nama_pegawai']) ?>
                                    </td>
                                    <td>
                                        <?php if ($row['jenis_kelamin'] === 'L'): ?>
                                            <span class="badge bg-info text-dark">
                                                <i class="bi bi-gender-male me-1"></i>Laki-laki
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-pink text-dark" style="background-color:#f8c0d0!important">
                                                <i class="bi bi-gender-female me-1"></i>Perempuan
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($row['pendidikan_terakhir']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?>
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            <?= htmlspecialchars($row['usia']) ?> tahun
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <!-- Tombol Edit -->
                                        <a href="edit.php?id=<?= (int)$row['id'] ?>"
                                            class="btn btn-warning btn-sm me-1"
                                            title="Edit data">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <!-- Tombol Hapus (trigger SweetAlert) -->
                                        <button type="button"
                                            class="btn btn-danger btn-sm btn-hapus"
                                            data-id="<?= (int)$row['id'] ?>"
                                            data-nama="<?= htmlspecialchars($row['nama_pegawai']) ?>"
                                            title="Hapus data">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>

                                        <!-- Form hapus tersembunyi (dikirim via JavaScript) -->
                                        <form id="form-hapus-<?= (int)$row['id'] ?>"
                                            action="delete.php"
                                            method="POST"
                                            class="d-none">
                                            <input type="hidden" name="id"
                                                value="<?= (int)$row['id'] ?>">
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Footer tabel: informasi jumlah data -->
        <?php if (!empty($pegawai)): ?>
            <div class="card-footer text-muted small py-2">
                Menampilkan <span id="rowCount"><?= count($pegawai) ?></span>
                dari <?= count($pegawai) ?> data
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>