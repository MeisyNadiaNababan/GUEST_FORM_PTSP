<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin Panel - PTSP Guest Form' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('css')
</head>
<body class="admin-body">

    {{-- TOMBOL BUKA SIDEBAR (muncul saat sidebar tertutup) --}}
    <button type="button" class="sidebar-reopen-btn" id="sidebarReopenBtn" title="Buka Sidebar">
        <i class="bi bi-chevron-right"></i>
    </button>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div>
                <strong>Admin Panel</strong>
                <div class="small text-muted">PTSP Guest Form</div>
            </div>
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Tutup Sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ ($activeMenu ?? '') === 'dashboard' ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tamu.index') }}" class="{{ ($activeMenu ?? '') === 'tamu' ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Data Tamu
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-keluar">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="admin-content">
        @yield('content')

        <footer class="admin-footer" style="background:#ffffff;">
            <div class="fw-bold text-primary">PTSP Guest Form</div>
            <div class="text-muted small">
                &copy; {{ date('Y') }} Layanan Terpadu Satu Pintu (PTSP). Seluruh hak cipta dilindungi.
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $ajaxHeaders = { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content };
    </script>

    <script>
        (function () {
            const body        = document.body;
            const btnTutup    = document.getElementById('sidebarToggleBtn');
            const btnBuka     = document.getElementById('sidebarReopenBtn');
            const STORAGE_KEY = 'ptsp_sidebar_collapsed';

            if (!btnTutup || !btnBuka) return;

            function terapkanStatus(collapsed) {
                body.classList.toggle('sidebar-collapsed', collapsed);
            }

            // Terapkan status tersimpan saat halaman dimuat
            terapkanStatus(localStorage.getItem(STORAGE_KEY) === '1');

            btnTutup.addEventListener('click', function () {
                terapkanStatus(true);
                localStorage.setItem(STORAGE_KEY, '1');
            });

            btnBuka.addEventListener('click', function () {
                terapkanStatus(false);
                localStorage.setItem(STORAGE_KEY, '0');
            });
        })();
    </script>

    @stack('js')
</body>
</html>