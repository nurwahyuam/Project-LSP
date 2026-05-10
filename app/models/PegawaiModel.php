<?php
/**
 * File     : app/models/PegawaiModel.php
 * Fungsi   : Model untuk operasi CRUD data pegawai ke database.
 *            Mengimplementasikan pola MVC (Model-View-Controller)
 *            di mana model bertanggung jawab atas logika data.
 *            Semua query menggunakan Prepared Statement untuk
 *            mencegah SQL Injection.
 */

require_once __DIR__ . '/../../config/database.php';

class PegawaiModel
{
    private PDO $db; // Instance koneksi PDO

    // Opsi valid untuk dropdown form (digunakan juga untuk validasi)
    public const JENIS_KELAMIN = ['L' => 'Laki-laki', 'P' => 'Perempuan'];
    public const PENDIDIKAN    = ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'];

    /**
     * Constructor: menginisialisasi koneksi database
     */
    public function __construct()
    {
        $this->db = getConnection();
    }

    // ============================================================
    // READ: Ambil semua data pegawai
    // ============================================================

    /**
     * Mengambil semua data pegawai dari database.
     * Menghitung usia dari tanggal lahir menggunakan fungsi MySQL
     * TIMESTAMPDIFF agar presisi dan konsisten.
     *
     * @return array Daftar pegawai beserta usia terhitung
     */
    public function getAll(): array
    {
        $sql = "SELECT
                    id,
                    nama_pegawai,
                    jenis_kelamin,
                    pendidikan_terakhir,
                    tanggal_lahir,
                    TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) AS usia,
                    created_at,
                    updated_at
                FROM pegawai
                ORDER BY nama_pegawai ASC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // ============================================================
    // READ: Ambil satu data pegawai berdasarkan ID
    // ============================================================

    /**
     * Mengambil satu baris data pegawai berdasarkan ID.
     * Menggunakan prepared statement dengan parameter binding
     * untuk mencegah SQL Injection.
     *
     * @param int $id ID pegawai yang dicari
     * @return array|false Data pegawai atau false jika tidak ditemukan
     */
    public function getById(int $id): array|false
    {
        $sql  = "SELECT * FROM pegawai WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ============================================================
    // CREATE: Tambah data pegawai baru
    // ============================================================

    /**
     * Menyimpan data pegawai baru ke database.
     * Kolom created_at dan updated_at diisi otomatis oleh MySQL.
     *
     * @param array $data Associative array berisi data pegawai
     * @return bool True jika berhasil, false jika gagal
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO pegawai
                    (nama_pegawai, jenis_kelamin, pendidikan_terakhir, tanggal_lahir)
                VALUES
                    (:nama_pegawai, :jenis_kelamin, :pendidikan_terakhir, :tanggal_lahir)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nama_pegawai'       => $data['nama_pegawai'],
            ':jenis_kelamin'      => $data['jenis_kelamin'],
            ':pendidikan_terakhir'=> $data['pendidikan_terakhir'],
            ':tanggal_lahir'      => $data['tanggal_lahir'],
        ]);
    }

    // ============================================================
    // UPDATE: Ubah data pegawai
    // ============================================================

    /**
     * Memperbarui data pegawai yang sudah ada berdasarkan ID.
     * Kolom updated_at diperbarui otomatis oleh MySQL (ON UPDATE).
     *
     * @param int   $id   ID pegawai yang akan diubah
     * @param array $data Associative array berisi data baru
     * @return bool True jika berhasil, false jika gagal
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE pegawai
                SET
                    nama_pegawai        = :nama_pegawai,
                    jenis_kelamin       = :jenis_kelamin,
                    pendidikan_terakhir = :pendidikan_terakhir,
                    tanggal_lahir       = :tanggal_lahir
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nama_pegawai'       => $data['nama_pegawai'],
            ':jenis_kelamin'      => $data['jenis_kelamin'],
            ':pendidikan_terakhir'=> $data['pendidikan_terakhir'],
            ':tanggal_lahir'      => $data['tanggal_lahir'],
            ':id'                 => $id,
        ]);
    }

    // ============================================================
    // DELETE: Hapus data pegawai
    // ============================================================

    /**
     * Menghapus data pegawai berdasarkan ID.
     * Dipanggil hanya setelah konfirmasi dari SweetAlert.
     *
     * @param int $id ID pegawai yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete(int $id): bool
    {
        $sql  = "DELETE FROM pegawai WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // ============================================================
    // STATISTIK: Data untuk Dashboard Grafik
    // ============================================================

    /**
     * Menghitung jumlah pegawai berdasarkan jenis kelamin.
     * Digunakan untuk grafik pie/doughnut di dashboard.
     *
     * @return array ['L' => jumlah, 'P' => jumlah]
     */
    public function countByGender(): array
    {
        $sql  = "SELECT jenis_kelamin, COUNT(*) AS jumlah
                 FROM pegawai
                 GROUP BY jenis_kelamin";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $result = ['L' => 0, 'P' => 0];
        foreach ($rows as $row) {
            $result[$row['jenis_kelamin']] = (int) $row['jumlah'];
        }
        return $result;
    }

    /**
     * Menghitung jumlah pegawai berdasarkan pendidikan terakhir.
     * Digunakan untuk grafik bar di dashboard.
     *
     * @return array Associative array [pendidikan => jumlah]
     */
    public function countByEducation(): array
    {
        $sql  = "SELECT pendidikan_terakhir, COUNT(*) AS jumlah
                 FROM pegawai
                 GROUP BY pendidikan_terakhir
                 ORDER BY FIELD(pendidikan_terakhir, 'SD','SMP','SMA/SMK','D3','S1','S2','S3')";
        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['pendidikan_terakhir']] = (int) $row['jumlah'];
        }
        return $result;
    }

    /**
     * Mengelompokkan pegawai berdasarkan rentang usia.
     * Digunakan untuk grafik bar usia di dashboard.
     * Rentang: <25, 25-34, 35-44, 45-54, 55+
     *
     * @return array Associative array [rentang_usia => jumlah]
     */
    public function countByAgeGroup(): array
    {
        $sql = "SELECT
                    CASE
                        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 25  THEN '< 25 Tahun'
                        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 35  THEN '25-34 Tahun'
                        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 45  THEN '35-44 Tahun'
                        WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 55  THEN '45-54 Tahun'
                        ELSE '55+ Tahun'
                    END AS kelompok_usia,
                    COUNT(*) AS jumlah
                FROM pegawai
                GROUP BY kelompok_usia
                ORDER BY MIN(TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()))";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['kelompok_usia']] = (int) $row['jumlah'];
        }
        return $result;
    }

    /**
     * Menghitung total pegawai untuk ditampilkan di summary card.
     *
     * @return int Total jumlah pegawai
     */
    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM pegawai");
        return (int) $stmt->fetchColumn();
    }
}
