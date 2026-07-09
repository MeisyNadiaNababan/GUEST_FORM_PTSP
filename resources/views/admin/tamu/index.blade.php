@extends('layouts.admin')

@section('content')
<div class="tamu-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="breadcrumb-small text-muted">Admin &gt; <span class="text-primary">Data Tamu</span></div>
            <h3 class="fw-bold mb-0">Data Tamu</h3>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tamu.create') }}" class="btn-tambah-data">
                <i class="bi bi-plus-lg"></i> Tambah Data
            </a>
            <a href="{{ route('admin.tamu.import.form') }}" class="btn-export-pdf">
                <i class="bi bi-file-earmark-excel"></i> Import Excel
            </a>
            <a href="{{ route('admin.tamu.export_pdf', request()->query()) }}" class="btn-export-pdf">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('admin.tamu.index') }}" class="filter-card mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Cari Nama atau Instansi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Ketik nama tamu atau asal instansi..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-5">
                <label class="form-label small">Rentang Tanggal</label>
                <div class="d-flex align-items-center gap-2">
                    <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
                    <span class="text-muted">s/d</span>
                    <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="semua" {{ request('status', 'semua') === 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="belum_ditangani" {{ request('status') === 'belum_ditangani' ? 'selected' : '' }}>Belum Ditangani</option>
                    <option value="sudah_ditangani" {{ request('status') === 'sudah_ditangani' ? 'selected' : '' }}>Sudah Ditangani</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn-filter-submit w-100"><i class="bi bi-funnel"></i></button>
            </div>
        </div>
    </form>

    @include('partials.flash-message')
    <div id="alertContainer"></div>

    {{-- TABLE --}}
    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-tamu">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal/Waktu</th>
                        <th>Nama Tamu</th>
                        <th>No Telepon</th>
                        <th>Instansi</th>
                        <th>Alamat</th>
                        <th>Keperluan</th>
                        <th>Bertemu Dengan</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tamus as $i => $t)
                    <tr>
                        <td>{{ $tamus->firstItem() + $i }}</td>
                        <td>{{ \Carbon\Carbon::parse($t->tanggal_waktu)->format('d M Y, H:i') }}</td>
                        <td class="fw-semibold">{{ $t->nama }}</td>
                        <td>{{ $t->no_telepon ?? '-' }}</td>
                        <td>{{ $t->instansi_perusahaan ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($t->alamat, 30) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($t->keperluan, 25) }}</td>
                        <td>{{ $t->bertemu_dengan }}</td>

                        {{-- KOLOM STATUS (klik untuk toggle) --}}
                        <td class="text-center">
                            <button type="button"
                                    class="btn-toggle-status {{ $t->status === 'sudah_ditangani' ? 'sudah' : 'belum' }}"
                                    data-id="{{ $t->id }}"
                                    data-url="{{ route('admin.tamu.toggle_status', $t->id) }}"
                                    title="Klik untuk ubah status">
                                <i class="bi {{ $t->status === 'sudah_ditangani' ? 'bi-check-circle' : 'bi-clock' }}"></i>
                                {{ $t->status === 'sudah_ditangani' ? 'Sudah Ditangani' : 'Belum Ditangani' }}
                            </button>
                        </td>

                        {{-- KOLOM AKSI: READ / UPDATE / DELETE --}}
                        <td class="text-center">
                            <div class="aksi-group">
                                <a href="{{ route('admin.tamu.show', $t->id) }}"
                                   class="btn-aksi btn-aksi-view"
                                   title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('admin.tamu.edit', $t->id) }}"
                                   class="btn-aksi btn-aksi-edit"
                                   title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.tamu.destroy', $t->id) }}"
                                      method="POST"
                                      class="form-delete-tamu d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data tamu &quot;{{ $t->nama }}&quot;? Data yang dihapus tidak dapat dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-aksi btn-aksi-delete" title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                            Tidak ada data tamu yang cocok.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tamus->total() > 0)
        <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top">
            <span class="text-muted small">
                Menampilkan {{ $tamus->firstItem() }} - {{ $tamus->lastItem() }} dari {{ $tamus->total() }} tamu
            </span>
            <div class="pagination-custom">
                {{ $tamus->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>

    {{-- FOOTER STATS --}}
    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="mini-stat">
                <div class="mini-stat-icon"><i class="bi bi-person-plus-fill"></i></div>
                <div>
                    <div class="text-muted small">{{ $labelTamuHariIni }}</div>
                    <div class="fw-bold fs-5">{{ $tamuHariIni }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mini-stat">
                <div class="mini-stat-icon dark"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <div class="text-muted small">Tingkat Penyelesaian</div>
                    <div class="fw-bold fs-5">{{ $tingkatSelesai }}%</div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('css')
<style>
    .table-tamu {
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-tamu thead th {
        border-bottom: 2px solid #e2e8f0;
        color: #64748b;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        font-weight: 700;
        padding: 14px 12px;
        background: #f8fafc;
        white-space: nowrap;
    }

    /* Garis pemisah antar baris */
    .table-tamu tbody tr {
        border-bottom: 1px solid #eef1f5;
        transition: background-color 0.15s ease;
    }

    .table-tamu tbody tr:last-child {
        border-bottom: none;
    }

    .table-tamu tbody tr:hover {
        background-color: #f8fafc;
    }

    .table-tamu tbody td {
        padding: 14px 12px;
        vertical-align: middle;
    }
</style>
@endpush

@push('js')
<script src="{{ asset('js/admin.js') }}"></script>
@endpush
@endsection