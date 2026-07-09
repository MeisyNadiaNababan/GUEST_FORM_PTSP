@extends('layouts.admin')

@section('content')
<div class="tamu-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="breadcrumb-small text-muted">
                Admin &gt; <a href="{{ route('admin.tamu.index') }}" class="text-decoration-none">Data Tamu</a> &gt;
                <span class="text-primary">Import Excel</span>
            </div>
            <h3 class="fw-bold mb-0">Import Data Tamu dari Excel</h3>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tamu.index') }}" class="btn-tambah-data">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @include('partials.flash-message')

    <div class="row g-3">
        {{-- FORM UPLOAD --}}
        <div class="col-lg-7">
            <div class="table-card p-4">
                <h5 class="fw-bold mb-3">Upload File Excel</h5>

                <form action="{{ route('admin.tamu.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small">Pilih File (.xlsx, .xls, .csv)</label>
                        <input type="file"
                               name="file_excel"
                               class="form-control @error('file_excel') is-invalid @enderror"
                               accept=".xlsx,.xls,.csv"
                               required>
                        @error('file_excel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Ukuran maksimal 5 MB. Gunakan format sesuai template.</div>
                    </div>

                    <button type="submit" class="btn-tambah-data">
                        <i class="bi bi-upload"></i> Import Sekarang
                    </button>
                </form>
            </div>

            {{-- HASIL GAGAL IMPORT (JIKA ADA) --}}
            @if(session('import_errors') && count(session('import_errors')) > 0)
            <div class="table-card p-4 mt-3">
                <h6 class="fw-bold text-danger mb-3">
                    <i class="bi bi-exclamation-triangle"></i>
                    Baris yang Gagal Diimpor ({{ count(session('import_errors')) }})
                </h6>
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Baris</th>
                                <th>Pesan Error</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('import_errors') as $err)
                            <tr>
                                <td>{{ $err['row'] }}</td>
                                <td class="text-danger small">{{ $err['message'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        {{-- PANDUAN & TEMPLATE --}}
        <div class="col-lg-5">
            <div class="table-card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> Panduan Import</h5>
                <ol class="ps-3 small text-muted">
                    <li class="mb-2">Download template Excel di bawah ini.</li>
                    <li class="mb-2">Isi data tamu sesuai format kolom pada template. Jangan mengubah nama kolom di baris pertama (header).</li>
                    <li class="mb-2">Kolom <strong>nama, no_telepon, alamat, keperluan, bertemu_dengan</strong> wajib diisi.</li>
                    <li class="mb-2">Kolom <strong>instansi_perusahaan</strong> boleh dikosongkan.</li>
                    <li class="mb-2">Kolom <strong>status</strong> diisi salah satu: <code>sudah_ditangani</code> atau <code>belum_ditangani</code>. Jika kosong, otomatis diset <code>belum_ditangani</code>.</li>
                    <li class="mb-2">Kolom <strong>tanggal_waktu</strong> diisi format <code>YYYY-MM-DD HH:MM</code> (contoh: 2026-07-09 14:30). Jika kosong, otomatis diisi waktu saat import.</li>
                    <li class="mb-2">Upload file yang sudah diisi melalui form di samping.</li>
                </ol>

                <a href="{{ route('admin.tamu.template') }}" class="btn-export-pdf w-100 justify-content-center d-flex">
                    <i class="bi bi-file-earmark-excel"></i> Download Template Excel
                </a>
            </div>
        </div>
    </div>

</div>
@endsection