@extends('layouts.admin')

@section('content')
<div class="dashboard-page">

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Ringkasan Statistik</h3>
            <p class="text-muted mb-0">Pantau aktivitas layanan terpadu secara real-time.</p>
        </div>
        <form method="GET" action="{{ route('admin.dashboard') }}" class="tanggal-badge-form">
            <label for="tanggalDashboard" class="tanggal-badge">
                <i class="bi bi-calendar3"></i>
                <input type="date" id="tanggalDashboard" name="tanggal"
                       value="{{ $tanggalPilih->format('Y-m-d') }}"
                       onchange="this.form.submit()">
            </label>
        </form>
    </div>

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-box">
                <div class="d-flex justify-content-between">
                    <div class="stat-box-icon"><i class="bi bi-person-plus-fill"></i></div>
                    @if($persenNaik != 0)
                        <span class="badge-percent {{ $persenNaik >= 0 ? 'up' : 'down' }}">
                            {{ $persenNaik >= 0 ? '+' : '' }}{{ $persenNaik }}%
                        </span>
                    @endif
                </div>
                <div class="stat-box-label mt-3">Total Tamu</div>
                <div class="stat-box-value">{{ $totalTamu }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-box">
                <div class="stat-box-icon"><i class="bi bi-person-plus-fill"></i></div>
                <div class="stat-box-label mt-3">Total Tamu Pada Tanggal Ini</div>
                <div class="stat-box-value">{{ $totalTamuHariIni }}</div>
            </div>
        </div>
    </div>

    {{-- DAFTAR TAMU HARI INI --}}
    <div class="table-card mb-4">
        <div class="table-card-header">
            <h6 class="mb-0 fw-bold">
                Daftar Tamu &mdash; {{ $tanggalPilih->translatedFormat('d F Y') }}
                @if($tanggalPilih->isToday()) <span class="text-muted fw-normal">(Hari Ini)</span> @endif
            </h6>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.tamu.export_pdf') }}" class="btn-export-pdf">
                    <i class="bi bi-download"></i> Export PDF
                </a>
                <a href="{{ route('admin.dashboard', ['tanggal' => $tanggalPilih->format('Y-m-d')]) }}" class="btn-perbarui">
                    <i class="bi bi-arrow-clockwise"></i> Perbarui
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Keperluan</th>
                        <th>Jam Datang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tamuHariIni as $i => $t)
                    <tr>
                        <td>{{ str_pad($tamuHariIni->firstItem() + $i, 2, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="fw-semibold">{{ $t->nama }}</div>
                            <div class="text-muted" style="font-size:0.75rem;">{{ $t->instansi_perusahaan ?? '-' }}</div>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($t->keperluan, 35) }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->tanggal_waktu)->format('H:i') }}</td>
                        <td>
                            <span class="badge-status {{ $t->status === 'sudah_ditangani' ? 'selesai' : 'menunggu' }}">
                                {{ $t->status === 'sudah_ditangani' ? 'Selesai' : 'Belum Ditangani' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada tamu hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top">
            <span class="text-muted small">
                Menampilkan {{ $tamuHariIni->count() }} dari {{ $menungguHariIni }} tamu yang menunggu
            </span>
            <div class="pagination-custom">
                {{ $tamuHariIni->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    {{-- TREN + INFO --}}
    <div class="row g-3">
        <div class="col-md-8">
            <div class="table-card p-4">
                <h6 class="fw-bold mb-4">Tren Kedatangan Tamu</h6>
                <div class="d-flex align-items-end justify-content-around" style="height:180px;">
                    @foreach(['Pagi' => $tren['pagi'], 'Siang' => $tren['siang'], 'Sore' => $tren['sore']] as $label => $val)
                        <div class="tren-bar-wrap">
                            <div class="tren-bar {{ $val === max($tren['pagi'],$tren['siang'],$tren['sore']) && $val > 0 ? 'active' : '' }}"
                                 style="height: {{ $tren['maxTren'] > 0 ? max(($val / $tren['maxTren']) * 140, 8) : 8 }}px;"
                                 title="{{ $val }} tamu"></div>
                            <div class="tren-label">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <h6 class="fw-bold text-primary mb-3">Informasi Penting</h6>

                @if($totalTamuHariIni === 0)
                    <div class="info-item">
                        <i class="bi bi-info-circle"></i>
                        Tidak ada aktivitas tamu pada tanggal ini.
                    </div>
                @else
                    @if($pertemuanTerdekat)
                        <div class="info-item">
                            <i class="bi bi-info-circle"></i>
                            Perlu ditangani: {{ $pertemuanTerdekat->nama }} dengan {{ $pertemuanTerdekat->bertemu_dengan }}
                            pukul {{ \Carbon\Carbon::parse($pertemuanTerdekat->tanggal_waktu)->format('H:i') }} WIB.
                        </div>
                    @else
                        <div class="info-item">
                            <i class="bi bi-info-circle"></i>
                            Tidak ada pertemuan yang belum ditangani pada tanggal ini.
                        </div>
                    @endif

                    <div class="info-item">
                        <i class="bi bi-bell"></i>
                        @if($menungguHariIni > 0)
                            Ada {{ $menungguHariIni }} tamu yang belum ditangani pada tanggal ini.
                        @else
                            Semua tamu pada tanggal ini sudah ditangani.
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection