<?php
/**
 * File     : app/controllers/PegawaiController.php
 * Fungsi   : Controller yang menangani semua request HTTP terkait
 *            manajemen data pegawai. Bertanggung jawab atas:
 *            - Menerima dan memproses input dari user
 *            - Memanggil model untuk operasi database
 *            - Menentukan view mana yang ditampilkan
 *            - Melakukan validasi data
 */

require_once __DIR__ . '/../models/PegawaiModel.php';

class PegawaiController
{
    private PegawaiModel $model;

    public function __construct()
    {
        $this->model = new PegawaiModel();
    }

    // ============================================================
    // INDEX: Tampilkan daftar semua pegawai
    // ============================================================

    /**
     * Menampilkan halaman daftar pegawai (tabel CRUD).
     * Membaca flash message dari session untuk notifikasi.
     */
    public function index(): void
    {
        $pegawai = $this->model->getAll();
        $message = $this->getFlashMessage();

        // Kirim data ke view
        require_once __DIR__ . '/../views/pegawai/index.php';
    }

    // ============================================================
    // CREATE: Form tambah & proses simpan
    // ============================================================

    /**
     * Menampilkan form tambah pegawai baru.
     */
    public function create(): void
    {
        $jenisKelaminOptions = PegawaiModel::JENIS_KELAMIN;
        $pendidikanOptions   = PegawaiModel::PENDIDIKAN;
        $errors              = [];
        $old                 = []; // Data lama untuk repopulate form

        require_once __DIR__ . '/../views/pegawai/create.php';
    }

    /**
     * Memproses data form tambah pegawai.
     * Melakukan validasi sebelum menyimpan ke database.
     */
    public function store(): void
    {
        // Ambil dan sanitasi data input
        $data = $this->sanitizeInput([
            'nama_pegawai'        => $_POST['nama_pegawai']        ?? '',
            'jenis_kelamin'       => $_POST['jenis_kelamin']       ?? '',
            'pendidikan_terakhir' => $_POST['pendidikan_terakhir'] ?? '',
            'tanggal_lahir'       => $_POST['tanggal_lahir']       ?? '',
        ]);

        // Validasi input
        $errors = $this->validatePegawai($data);

        if (!empty($errors)) {
            // Ada error: tampilkan kembali form dengan pesan error
            $jenisKelaminOptions = PegawaiModel::JENIS_KELAMIN;
            $pendidikanOptions   = PegawaiModel::PENDIDIKAN;
            $old                 = $data;
            require_once __DIR__ . '/../views/pegawai/create.php';
            return;
        }

        // Simpan ke database
        if ($this->model->create($data)) {
            $this->setFlashMessage('success', 'Data pegawai berhasil ditambahkan!');
        } else {
            $this->setFlashMessage('error', 'Gagal menambahkan data pegawai.');
        }

        $this->redirect('index.php');
    }

    // ============================================================
    // EDIT: Form edit & proses update
    // ============================================================

    /**
     * Menampilkan form edit pegawai dengan data yang sudah ada.
     *
     * @param int $id ID pegawai yang akan diedit
     */
    public function edit(int $id): void
    {
        $pegawai = $this->model->getById($id);

        if (!$pegawai) {
            $this->setFlashMessage('error', 'Data pegawai tidak ditemukan.');
            $this->redirect('index.php');
            return;
        }

        $jenisKelaminOptions = PegawaiModel::JENIS_KELAMIN;
        $pendidikanOptions   = PegawaiModel::PENDIDIKAN;
        $errors              = [];

        require_once __DIR__ . '/../views/pegawai/edit.php';
    }

    /**
     * Memproses data form edit pegawai.
     *
     * @param int $id ID pegawai yang akan diupdate
     */
    public function update(int $id): void
    {
        $data = $this->sanitizeInput([
            'nama_pegawai'        => $_POST['nama_pegawai']        ?? '',
            'jenis_kelamin'       => $_POST['jenis_kelamin']       ?? '',
            'pendidikan_terakhir' => $_POST['pendidikan_terakhir'] ?? '',
            'tanggal_lahir'       => $_POST['tanggal_lahir']       ?? '',
        ]);

        $errors = $this->validatePegawai($data);

        if (!empty($errors)) {
            // Tampilkan form edit kembali dengan error
            $pegawai             = array_merge(['id' => $id], $data);
            $jenisKelaminOptions = PegawaiModel::JENIS_KELAMIN;
            $pendidikanOptions   = PegawaiModel::PENDIDIKAN;
            require_once __DIR__ . '/../views/pegawai/edit.php';
            return;
        }

        if ($this->model->update($id, $data)) {
            $this->setFlashMessage('success', 'Data pegawai berhasil diperbarui!');
        } else {
            $this->setFlashMessage('error', 'Gagal memperbarui data pegawai.');
        }

        $this->redirect('index.php');
    }

    // ============================================================
    // DELETE: Hapus data pegawai
    // ============================================================

    /**
     * Menghapus data pegawai berdasarkan ID.
     * Hanya memproses request POST untuk keamanan (mencegah CSRF via URL).
     *
     * @param int $id ID pegawai yang akan dihapus
     */
    public function destroy(int $id): void
    {
        // Hanya proses jika method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
            return;
        }

        if ($this->model->delete($id)) {
            $this->setFlashMessage('success', 'Data pegawai berhasil dihapus!');
        } else {
            $this->setFlashMessage('error', 'Gagal menghapus data pegawai.');
        }

        $this->redirect('index.php');
    }

    // ============================================================
    // PRIVATE HELPER METHODS
    // ============================================================

    /**
     * Memvalidasi data input pegawai.
     * Mengembalikan array error (kosong jika valid).
     *
     * @param array $data Data yang akan divalidasi
     * @return array Array berisi pesan error (kosong jika valid)
     */
    private function validatePegawai(array $data): array
    {
        $errors = [];

        // Validasi nama pegawai
        if (empty($data['nama_pegawai'])) {
            $errors['nama_pegawai'] = 'Nama pegawai wajib diisi.';
        } elseif (strlen($data['nama_pegawai']) < 3) {
            $errors['nama_pegawai'] = 'Nama pegawai minimal 3 karakter.';
        } elseif (strlen($data['nama_pegawai']) > 100) {
            $errors['nama_pegawai'] = 'Nama pegawai maksimal 100 karakter.';
        } elseif (!preg_match("/^[a-zA-Z\s'.-]+$/u", $data['nama_pegawai'])) {
            $errors['nama_pegawai'] = 'Nama hanya boleh mengandung huruf, spasi, dan tanda baca umum.';
        }

        // Validasi jenis kelamin
        if (empty($data['jenis_kelamin'])) {
            $errors['jenis_kelamin'] = 'Jenis kelamin wajib dipilih.';
        } elseif (!array_key_exists($data['jenis_kelamin'], PegawaiModel::JENIS_KELAMIN)) {
            $errors['jenis_kelamin'] = 'Pilihan jenis kelamin tidak valid.';
        }

        // Validasi pendidikan terakhir
        if (empty($data['pendidikan_terakhir'])) {
            $errors['pendidikan_terakhir'] = 'Pendidikan terakhir wajib dipilih.';
        } elseif (!in_array($data['pendidikan_terakhir'], PegawaiModel::PENDIDIKAN, true)) {
            $errors['pendidikan_terakhir'] = 'Pilihan pendidikan tidak valid.';
        }

        // Validasi tanggal lahir
        if (empty($data['tanggal_lahir'])) {
            $errors['tanggal_lahir'] = 'Tanggal lahir wajib diisi.';
        } else {
            $tgl = DateTime::createFromFormat('Y-m-d', $data['tanggal_lahir']);
            if (!$tgl || $tgl->format('Y-m-d') !== $data['tanggal_lahir']) {
                $errors['tanggal_lahir'] = 'Format tanggal lahir tidak valid.';
            } else {
                $today = new DateTime();
                $usia  = $today->diff($tgl)->y;
                if ($tgl > $today) {
                    $errors['tanggal_lahir'] = 'Tanggal lahir tidak boleh di masa depan.';
                } elseif ($usia < 15) {
                    $errors['tanggal_lahir'] = 'Usia pegawai minimal 15 tahun.';
                } elseif ($usia > 70) {
                    $errors['tanggal_lahir'] = 'Usia pegawai maksimal 70 tahun.';
                }
            }
        }

        return $errors;
    }

    /**
     * Membersihkan dan menyaring data input dari user.
     * Mencegah XSS dengan menghapus tag HTML dan whitespace berlebih.
     *
     * @param array $data Data mentah dari user
     * @return array Data yang sudah dibersihkan
     */
    private function sanitizeInput(array $data): array
    {
        $clean = [];
        foreach ($data as $key => $value) {
            $clean[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
        }
        return $clean;
    }

    /**
     * Menyimpan pesan flash ke session.
     * Pesan ini ditampilkan sekali setelah redirect.
     *
     * @param string $type    Tipe pesan: 'success' atau 'error'
     * @param string $message Isi pesan
     */
    private function setFlashMessage(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * Mengambil dan menghapus pesan flash dari session.
     * Pesan hanya tampil sekali (flash = kilat, cepat hilang).
     *
     * @return array|null Array flash message atau null
     */
    private function getFlashMessage(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']); // Hapus setelah dibaca
            return $flash;
        }
        return null;
    }

    /**
     * Redirect ke URL tertentu.
     *
     * @param string $url URL tujuan redirect
     */
    private function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
}
