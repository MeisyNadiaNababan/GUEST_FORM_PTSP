@extends('layouts.app')

@section('content')
<div class="formulir-page">
    <div class="container-fluid px-4 py-5 text-center" style="max-width:700px; margin:0 auto;">

        <div class="success-icon mx-auto mb-4">
            <i class="bi bi-check-lg"></i>
        </div>

        <h2 class="fw-bold mb-2">Data Berhasil Terkirim!</h2>
        <p class="text-muted mb-4">Terima kasih telah mengisi buku tamu digital kami.</p>

        <div class="success-card mx-auto">
            <div class="row">
                <div class="col-6 text-start">
                    <div class="ringkasan-label">NOMOR ANTREAN/PENDAFTARAN</div>
                    <div class="fw-bold text-primary fs-5">
                        <i class="bi bi-ticket-perforated"></i> {{ $tamu->nomor_pendaftaran }}
                    </div>
                </div>
                <div class="col-6 text-start">
                    <div class="ringkasan-label">WAKTU KEDATANGAN</div>
                    <div class="fw-semibold">
                        <i class="bi bi-clock"></i> {{ $tamu->tanggal_waktu_indo }}
                    </div>
                </div>
            </div>
        </div>

        <div class="alert-info-ptsp mt-4 text-start">
            <i class="bi bi-info-circle"></i>
            Silakan tunjukkan layar ini atau sebutkan nomor pendaftaran Anda kepada petugas di lobi.
        </div>

        <a href="{{ route('landing') }}" class="btn btn-primary-ptsp w-100 mt-4 py-2">
            <i class="bi bi-house-door"></i> Selesai / Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
