<?php

/**
 * File     : app/views/pegawai/create.php
 * Fungsi   : Form tambah data pegawai.
 *
 * Variabel dari Controller:
 * - $jenisKelaminOptions (array)
 * - $pendidikanOptions   (array)
 * - $errors              (array)
 * - $old                 (array)
 */

/**
 * Default variable agar tidak dianggap undefined
 * oleh Intelephense
 */
$jenisKelaminOptions = $jenisKelaminOptions ?? [];
$pendidikanOptions = $pendidikanOptions ?? [];
$errors = $errors ?? [];
$old = $old ?? [];

$pageTitle = 'Tambah Pegawai';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="px-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="index.php">Data Pegawai</a></li>
            <li class="breadcrumb-item active">Tambah Pegawai</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-person-plus-fill me-2"></i>Form Tambah Pegawai
                    </h5>
                </div>

                <div class="card-body p-4">

                    <!-- Tanda (*) wajib diisi -->
                    <p class="text-muted small mb-4">
                        <span class="text-danger">*</span> Wajib diisi
                    </p>

                    <!--
                    Form menggunakan method POST untuk keamanan.
                    Data sensitif tidak tampil di URL.
                    action mengarah ke create.php (router memproses).
                -->
                    <form action="create.php" method="POST" id="formPegawai" novalidate>

                        <!-- ======================================
                         Field: Nama Pegawai
                         ====================================== -->
                        <div class="mb-3">
                            <label for="nama_pegawai" class="form-label fw-semibold">
                                Nama Pegawai <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                id="nama_pegawai"
                                name="nama_pegawai"
                                class="form-control <?= isset($errors['nama_pegawai']) ? 'is-invalid' : '' ?>"
                                value="<?= htmlspecialchars($old['nama_pegawai'] ?? '') ?>"
                                placeholder="Masukkan nama lengkap"
                                maxlength="100"
                                required
                                autocomplete="off">
                            <?php if (isset($errors['nama_pegawai'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['nama_pegawai']) ?>
                                </div>
                            <?php else: ?>
                                <div class="form-text">Nama lengkap sesuai KTP, 3-100 karakter.</div>
                            <?php endif; ?>
                        </div>

                        <!-- ======================================
                         Field: Jenis Kelamin
                         ====================================== -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jenis Kelamin <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-3">
                                <?php foreach ($jenisKelaminOptions as $value => $label): ?>
                                    <div class="form-check">
                                        <input class="form-check-input <?= isset($errors['jenis_kelamin']) ? 'is-invalid' : '' ?>"
                                            type="radio"
                                            name="jenis_kelamin"
                                            id="jk_<?= $value ?>"
                                            value="<?= htmlspecialchars($value) ?>"
                                            <?= ($old['jenis_kelamin'] ?? '') === $value ? 'checked' : '' ?>
                                            required>
                                        <label class="form-check-label" for="jk_<?= $value ?>">
                                            <i class="bi bi-gender-<?= $value === 'L' ? 'male' : 'female' ?> me-1"></i>
                                            <?= htmlspecialchars($label) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (isset($errors['jenis_kelamin'])): ?>
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    <?= htmlspecialchars($errors['jenis_kelamin']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- ======================================
                         Field: Pendidikan Terakhir
                         ====================================== -->
                        <div class="mb-3">
                            <label for="pendidikan_terakhir" class="form-label fw-semibold">
                                Pendidikan Terakhir <span class="text-danger">*</span>
                            </label>
                            <select id="pendidikan_terakhir"
                                name="pendidikan_terakhir"
                                class="form-select <?= isset($errors['pendidikan_terakhir']) ? 'is-invalid' : '' ?>"
                                required>
                                <option value="">-- Pilih Pendidikan --</option>
                                <?php foreach ($pendidikanOptions as $pend): ?>
                                    <option value="<?= htmlspecialchars($pend) ?>"
                                        <?= ($old['pendidikan_terakhir'] ?? '') === $pend ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($pend) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['pendidikan_terakhir'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['pendidikan_terakhir']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- ======================================
                         Field: Tanggal Lahir
                         ====================================== -->
                        <div class="mb-4">
                            <label for="tanggal_lahir" class="form-label fw-semibold">
                                Tanggal Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                id="tanggal_lahir"
                                name="tanggal_lahir"
                                class="form-control <?= isset($errors['tanggal_lahir']) ? 'is-invalid' : '' ?>"
                                value="<?= htmlspecialchars($old['tanggal_lahir'] ?? '') ?>"
                                max="<?= date('Y-m-d', strtotime('-15 years')) ?>"
                                min="<?= date('Y-m-d', strtotime('-70 years')) ?>"
                                required>
                            <?php if (isset($errors['tanggal_lahir'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['tanggal_lahir']) ?>
                                </div>
                            <?php else: ?>
                                <div class="form-text">Usia pegawai antara 15 - 70 tahun.</div>
                            <?php endif; ?>
                        </div>

                        <!-- ======================================
                         Tombol Aksi
                         ====================================== -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save-fill me-1"></i>Simpan Data
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                        </div>

                    </form>
                </div><!-- /.card-body -->
            </div><!-- /.card -->

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>