<?php
/**
 * File     : config/database.php
 * Fungsi   : Konfigurasi koneksi ke database MySQL menggunakan PDO.
 *            PDO (PHP Data Objects) dipilih karena:
 *            - Mendukung prepared statements (mencegah SQL Injection)
 *            - Lebih fleksibel dibandingkan mysqli
 *            - Error handling yang lebih baik
 */

// ============================================================
// Konfigurasi Database
// ============================================================
define('DB_HOST',    'localhost');  // Alamat server database
define('DB_NAME',    'simda');      // Nama database
define('DB_USER',    'root');       // Username database
define('DB_PASS',    '');           // Password database
define('DB_CHARSET', 'utf8mb4');    // Charset untuk mendukung karakter Unicode

/**
 * Fungsi getConnection()
 * Mengembalikan instance koneksi PDO ke database.
 * Menggunakan singleton pattern sederhana agar koneksi
 * tidak dibuat berulang-ulang dalam satu request.
 *
 * @return PDO Instance koneksi PDO
 * @throws PDOException Jika koneksi gagal
 */
function getConnection(): PDO
{
    static $pdo = null; // Static variable: hanya diinisialisasi sekali

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lempar exception saat error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch sebagai array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Gunakan prepared statement native
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Pada production: jangan tampilkan detail error ke user
            // Untuk keperluan pengembangan, kita tampilkan pesan error
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    }

    return $pdo;
}
