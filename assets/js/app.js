/**
 * File     : assets/js/app.js
 * Fungsi   : JavaScript utama aplikasi SIMDA.
 *            Menangani:
 *            1. Konfirmasi hapus data menggunakan SweetAlert2
 *            2. Filter/pencarian tabel data pegawai
 *            3. Inisialisasi grafik Chart.js di dashboard
 *
 * Library yang digunakan (dimuat di footer.php):
 * - Bootstrap 5 JS Bundle
 * - SweetAlert2 v11
 * - Chart.js v4
 */

'use strict'; // Aktifkan strict mode untuk kode yang lebih aman

// ============================================================
// 1. KONFIRMASI HAPUS DATA (SweetAlert2)
//    Dipanggil saat tombol .btn-hapus diklik.
//    Form hapus dikirim HANYA jika user mengklik "Ya, hapus!".
// ============================================================

/**
 * Menginisialisasi event listener untuk semua tombol hapus.
 * Menggunakan event delegation agar bekerja meski tabel di-render ulang.
 */
function initDeleteConfirmation() {
    // Gunakan document.body sebagai target event delegation
    document.body.addEventListener('click', function (event) {
        const button = event.target.closest('.btn-hapus');
        if (!button) return;

        event.preventDefault();

        const idPegawai  = button.dataset.id;    // ID dari data-id attribute
        const namaPegawai = button.dataset.nama; // Nama dari data-nama attribute

        // Tampilkan popup konfirmasi SweetAlert2
        Swal.fire({
            title: 'Konfirmasi Hapus',
            html: `Apakah Anda yakin ingin menghapus data:<br>
                   <strong class="text-danger">${namaPegawai}</strong>?<br>
                   <small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
            icon: 'warning',
            iconColor: '#f59e0b',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',   // Merah untuk konfirmasi hapus
            cancelButtonColor:  '#6c757d',   // Abu-abu untuk batal
            confirmButtonText:  '<i class="bi bi-trash-fill me-1"></i> Ya, Hapus!',
            cancelButtonText:   '<i class="bi bi-x-lg me-1"></i> Batal',
            focusCancel: true,              // Default fokus ke Batal (lebih aman)
            reverseButtons: true,           // Batal di kiri, Hapus di kanan
            customClass: {
                popup:   'shadow',
                actions: 'gap-2',
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                // User mengkonfirmasi: submit form hapus yang tersembunyi
                const form = document.getElementById('form-hapus-' + idPegawai);
                if (form) {
                    form.submit();
                }
            }
            // Jika user klik Batal atau tutup dialog: tidak ada aksi
        });
    });
}

// ============================================================
// 2. FILTER & PENCARIAN TABEL
//    Memfilter baris tabel secara real-time tanpa reload halaman.
//    Menggabungkan filter: search text + jenis kelamin + pendidikan.
// ============================================================

/**
 * Menginisialisasi fitur filter tabel pegawai.
 * Bekerja secara client-side (tanpa request ke server).
 */
function initTableFilter() {
    const searchInput      = document.getElementById('searchInput');
    const filterGender     = document.getElementById('filterGender');
    const filterPendidikan = document.getElementById('filterPendidikan');
    const table            = document.getElementById('tablePegawai');
    const rowCountEl       = document.getElementById('rowCount');

    // Keluar jika elemen tidak ditemukan (bukan halaman daftar)
    if (!searchInput || !table) return;

    /**
     * Fungsi filter utama: menyembunyikan baris yang tidak sesuai kriteria.
     */
    function filterTable() {
        const keyword   = searchInput.value.toLowerCase().trim();
        const gender    = filterGender    ? filterGender.value    : '';
        const pendidikan = filterPendidikan ? filterPendidikan.value : '';

        const rows    = table.querySelectorAll('tbody tr');
        let visibleCount = 0;

        rows.forEach(function (row) {
            // Ambil teks nama pegawai dari kolom kedua
            const nama        = row.cells[1]?.textContent.toLowerCase() ?? '';
            const rowGender   = row.dataset.gender    ?? '';
            const rowPend     = row.dataset.pendidikan ?? '';

            // Cek semua kondisi filter
            const matchSearch    = nama.includes(keyword);
            const matchGender    = gender    === '' || rowGender === gender;
            const matchPendidikan = pendidikan === '' || rowPend === pendidikan;

            if (matchSearch && matchGender && matchPendidikan) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Update counter jumlah data yang ditampilkan
        if (rowCountEl) {
            rowCountEl.textContent = visibleCount;
        }
    }

    // Daftarkan event listener pada setiap elemen filter
    searchInput.addEventListener('input',  filterTable);
    if (filterGender)     filterGender.addEventListener('change',  filterTable);
    if (filterPendidikan) filterPendidikan.addEventListener('change', filterTable);
}

// ============================================================
// 3. CHART.JS - INISIALISASI GRAFIK DASHBOARD
//    Dijalankan hanya jika elemen canvas grafik ditemukan.
// ============================================================

/**
 * Konfigurasi warna tema yang digunakan konsisten di semua grafik.
 * Menggunakan palette yang kontras dan mudah dibedakan.
 */
const CHART_COLORS = {
    blue:    'rgba(13,  110, 253, 0.85)',
    pink:    'rgba(220,  53,  69, 0.75)',
    green:   'rgba( 25, 135,  84, 0.85)',
    orange:  'rgba(253, 126,  20, 0.85)',
    teal:    'rgba( 32, 201, 151, 0.85)',
    purple:  'rgba(111,  66, 193, 0.85)',
    yellow:  'rgba(255, 193,   7, 0.85)',
};

/**
 * Opsi default yang digunakan oleh semua grafik bar.
 * Memastikan tampilan konsisten dan responsif.
 */
const DEFAULT_BAR_OPTIONS = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
        legend: {
            display: false, // Sembunyikan legend untuk bar chart (label sudah di sumbu X)
        },
        tooltip: {
            callbacks: {
                // Custom tooltip: tampilkan jumlah + " pegawai"
                label: function (context) {
                    return ' ' + context.raw + ' pegawai';
                }
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 1,         // Langkah Y selalu bilangan bulat
                precision: 0,
            },
            grid: {
                color: 'rgba(0,0,0,0.05)', // Grid tipis
            }
        },
        x: {
            grid: { display: false } // Tanpa grid vertikal
        }
    }
};

/**
 * Membuat Grafik 1: Donut chart perbandingan jenis kelamin.
 * Menggunakan data dari variabel PHP yang sudah di-output ke halaman.
 */
function initChartGender() {
    const canvas = document.getElementById('chartGender');
    if (!canvas || typeof dataGender === 'undefined') return;

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: dataGender.labels,
            datasets: [{
                data: dataGender.data,
                backgroundColor: [CHART_COLORS.blue, CHART_COLORS.pink],
                borderColor:     ['#fff', '#fff'],
                borderWidth: 3,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            cutout: '65%', // Ketebalan cincin donut
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        font: { size: 13 },
                        usePointStyle: true,
                        pointStyleWidth: 10,
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const total   = context.dataset.data.reduce((a, b) => a + b, 0);
                            const value   = context.raw;
                            const percent = total > 0 ? Math.round(value / total * 100) : 0;
                            return ` ${value} pegawai (${percent}%)`;
                        }
                    }
                }
            }
        }
    });
}

/**
 * Membuat Grafik 2: Bar chart distribusi pendidikan terakhir.
 */
function initChartPendidikan() {
    const canvas = document.getElementById('chartPendidikan');
    if (!canvas || typeof dataPendidikan === 'undefined') return;

    const colors = [
        CHART_COLORS.teal,
        CHART_COLORS.green,
        CHART_COLORS.blue,
        CHART_COLORS.purple,
        CHART_COLORS.orange,
        CHART_COLORS.pink,
        CHART_COLORS.yellow,
    ];

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: dataPendidikan.labels,
            datasets: [{
                label: 'Jumlah Pegawai',
                data: dataPendidikan.data,
                backgroundColor: colors.slice(0, dataPendidikan.labels.length),
                borderRadius: 6,       // Sudut melengkung pada bar
                borderSkipped: false,
            }]
        },
        options: {
            ...DEFAULT_BAR_OPTIONS,
            plugins: {
                ...DEFAULT_BAR_OPTIONS.plugins,
                title: {
                    display: false,
                }
            }
        }
    });
}

/**
 * Membuat Grafik 3: Bar chart horizontal kelompok usia.
 * Menggunakan tipe 'bar' dengan indexAxis: 'y' untuk horizontal.
 */
function initChartUsia() {
    const canvas = document.getElementById('chartUsia');
    if (!canvas || typeof dataUsia === 'undefined') return;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: dataUsia.labels,
            datasets: [{
                label: 'Jumlah Pegawai',
                data: dataUsia.data,
                backgroundColor: CHART_COLORS.orange,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',   // Mengubah bar chart menjadi horizontal
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return ' ' + context.raw + ' pegawai';
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });
}

// ============================================================
// 4. VALIDASI FORM CLIENT-SIDE
//    Validasi tambahan di sisi client (backup dari server-side).
//    Server-side validation tetap menjadi acuan utama keamanan.
// ============================================================

/**
 * Menambahkan validasi Bootstrap pada semua form dengan atribut novalidate.
 * Menampilkan feedback Bootstrap saat form di-submit.
 */
function initFormValidation() {
    const forms = document.querySelectorAll('form[novalidate]');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

// ============================================================
// ENTRY POINT: Jalankan semua inisialisasi saat DOM siap
// ============================================================

document.addEventListener('DOMContentLoaded', function () {
    initDeleteConfirmation(); // Konfirmasi hapus (semua halaman)
    initTableFilter();        // Filter tabel (halaman daftar)
    initChartGender();        // Grafik jenis kelamin (dashboard)
    initChartPendidikan();    // Grafik pendidikan (dashboard)
    initChartUsia();          // Grafik usia (dashboard)
    initFormValidation();     // Validasi form (halaman create/edit)
});
