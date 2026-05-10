<!--
    File     : app/views/layouts/footer.php
    Fungsi   : Template footer yang menutup semua halaman.
               Berisi penutup kontainer, Bootstrap JS, SweetAlert2,
               Chart.js, dan custom JavaScript.
-->

</div><!-- /.container-fluid -->

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="footer mt-auto py-3 bg-light border-top">
    <div class="container-fluid text-center text-muted small">
        <span>
            <i class="bi bi-people-fill text-primary"></i>
            <strong>SIMDA</strong> &mdash; Sistem Informasi Manajemen Data Pegawai
        </span>
        <span class="mx-2">&bull;</span>
        <span>&copy; <?= date('Y') ?></span>
    </div>
</footer>

<!-- ============================================================
     JAVASCRIPT LIBRARIES
     Urutan pemuatan penting: Bootstrap → SweetAlert2 → Chart.js → Custom
     ============================================================ -->

<!-- Bootstrap 5 JS Bundle (termasuk Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 - Library popup konfirmasi yang elegan -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Chart.js - Library visualisasi grafik -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

<!-- Custom JavaScript Aplikasi -->
<script src="assets/js/app.js"></script>

</body>
</html>
