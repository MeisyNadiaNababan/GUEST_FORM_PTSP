<nav class="ptsp-navbar">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
        <a href="{{ route('landing') }}" class="brand d-flex align-items-center gap-2">
            <img src="{{ asset('images/logo-ptsp.png') }}" alt="PTSP Guest Form" class="brand-logo" width="52" height="52">
            <span>PTSP Guest Form</span>
        </a>

        <div class="nav-links d-none d-md-flex align-items-center gap-4">
            <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('formulir.index') }}" class="{{ request()->routeIs('formulir.*') ? 'active' : '' }}">Formulir</a>
        </div>

        <a href="{{ route('admin.login') }}" class="btn-masuk-admin">Masuk Admin</a>
    </div>
</nav>