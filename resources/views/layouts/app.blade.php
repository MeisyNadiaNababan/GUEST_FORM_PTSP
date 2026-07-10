<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? 'Layanan Terpadu Digital - Pendaftaran tamu dan akses layanan publik dalam satu pintu.' }}">
    <meta name="theme-color" content="#0d6efd">
    <title>{{ $title ?? 'PTSP Guest Form' }}</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-ptsp.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-ptsp.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-ptsp.png') }}">

    {{-- Preconnect: percepat koneksi awal ke CDN font & library --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @hasSection('is_admin')
        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
        <link rel="stylesheet" href="{{ asset('css/formguest.css') }}">
        <link rel="stylesheet" href="{{ asset('css/detailform.css') }}">
        <link rel="stylesheet" href="{{ asset('css/hasilform.css') }}">
    @endif

    @stack('css')
</head>
<body class="@yield('body_class')">

    @unless (View::hasSection('is_admin'))
        @include('partials.navbar')
    @endunless

    <main>
        @yield('content')
    </main>

    @unless (View::hasSection('is_admin'))
        @include('partials.footer')
    @endunless

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" defer></script>
    @stack('js')
</body>
</html>