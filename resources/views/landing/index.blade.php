@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section class="hero-section" id="beranda">
    <div class="container-fluid px-4 py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="hero-title">
                    Selamat Datang di <span class="text-primary">Layanan Terpadu Digital</span>
                </h1>
                <p class="hero-desc">
                    Solusi praktis dan cepat untuk pendaftaran tamu serta akses layanan publik dalam satu pintu.
                    Efisien, transparan, dan terpercaya.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="{{ route('formulir.index') }}" class="btn btn-primary-ptsp">Isi Buku Tamu Digital</a>
                    <a href="#layanan" class="btn btn-outline-ptsp">Pelajari Layanan</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-illustration">
                    <img src="{{ asset('images/landingpage.png') }}" alt="Ilustrasi Layanan PTSP Digital" class="hero-illustration-img">
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-4 pb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="stat-value">{{ max($totalTamu, 1000) }}+</div>
                        <div class="stat-label">Tamu Terlayani</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                    <div>
                        <div class="stat-value">Proses Cepat</div>
                        <div class="stat-label">Tanpa Antre Lama</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LAYANAN --}}
<section id="layanan" class="py-5">
    <div class="container-fluid px-4 text-center">
        <h2 class="section-title">Layanan Kami</h2>
        <p class="section-desc mx-auto" style="max-width:560px;">
            Pilih jenis layanan yang Anda butuhkan untuk memulai pendaftaran atau konsultasi digital.
        </p>

        <div class="row g-3 mt-4">
            <div class="col-md-3 col-6">
                <div class="layanan-card">
                    <div class="layanan-icon"><i class="bi bi-building"></i></div>
                    <h6>Perizinan Bangunan</h6>
                    <p>Pengajuan IMB dan konsultasi teknis pembangunan.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="layanan-card">
                    <div class="layanan-icon"><i class="bi bi-briefcase"></i></div>
                    <h6>Izin Usaha (NIB)</h6>
                    <p>Pendaftaran izin operasional dan Nomor Induk Berusaha.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="layanan-card">
                    <div class="layanan-icon"><i class="bi bi-journal-text"></i></div>
                    <h6>Konsultasi Pajak</h6>
                    <p>Pelayanan informasi pajak daerah dan retribusi.</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="layanan-card">
                    <div class="layanan-icon"><i class="bi bi-shield-plus"></i></div>
                    <h6>Kesehatan &amp; Lingkungan</h6>
                    <p>Izin sanitasi, amdal, dan layanan kesehatan masyarakat.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CARA PENGGUNAAN --}}
<section class="cara-section">
    <div class="container">

        <div class="text-center">
            <h2 class="section-title">
                Cara Penggunaan
            </h2>

            <p class="section-desc mt-3">
                Ikuti langkah sederhana berikut untuk mendapatkan layanan PTSP.
            </p>
        </div>

        <div class="cara-flow">

            <!-- Langkah 1 -->
            <div class="cara-step">
                <div class="cara-num">
                    1
                </div>

                <h6>
                    Isi Formulir
                </h6>

                <p>
                    Lengkapi data diri dan tujuan kunjungan
                    Anda secara digital.
                </p>
            </div>

            <!-- Garis -->
            <div class="cara-connector"></div>

            <!-- Langkah 2 -->
            <div class="cara-step">
                <div class="cara-num">
                    2
                </div>

                <h6>
                    Temui Petugas
                </h6>

                <p>
                    Datangi loket pelayanan dan temui
                    petugas sesuai kebutuhan layanan Anda.
                </p>
            </div>

        </div>

    </div>
</section>

@endsection