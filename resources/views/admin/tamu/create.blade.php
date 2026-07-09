@extends('layouts.admin')

@section('content')
<div class="tamu-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="breadcrumb-small text-muted">
                Admin &gt; <a href="{{ route('admin.tamu.index') }}" class="text-decoration-none">Data Tamu</a> &gt;
                <span class="text-primary">Tambah</span>
            </div>
            <h3 class="fw-bold mb-0">Tambah Data Tamu</h3>
        </div>
        <a href="{{ route('admin.tamu.index') }}" class="btn-export-pdf">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <div class="form-card-title">
            <div class="bar"></div>
            <div>
                <p>Isi informasi tamu baru di bawah ini</p>
            </div>
        </div>

        <form action="{{ route('admin.tamu.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Tamu</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ old('nama') }}" placeholder="Masukkan nama tamu" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Instansi / Perusahaan</label>
                    <input type="text" name="instansi_perusahaan" class="form-control"
                           value="{{ old('instansi_perusahaan') }}" placeholder="Opsional">
                </div>

                <div class="col-md-6">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="no_telepon" class="form-control"
                           value="{{ old('no_telepon') }}" placeholder="Masukkan nomor telepon tamu" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Hari, Tanggal &amp; Waktu</label>
                    <input type="datetime-local" name="tanggal_waktu" class="form-control"
                           value="{{ old('tanggal_waktu', now()->format('Y-m-d\TH:i')) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"
                              placeholder="Masukkan alamat tamu" required>{{ old('alamat') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Keperluan</label>
                    <textarea name="keperluan" class="form-control" rows="2"
                              placeholder="Masukkan keperluan tamu" required>{{ old('keperluan') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Bertemu Dengan</label>
                    <input type="text" name="bertemu_dengan" class="form-control"
                           value="{{ old('bertemu_dengan') }}" placeholder="Nama yang dituju" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="belum_ditangani" {{ old('status', 'belum_ditangani') === 'belum_ditangani' ? 'selected' : '' }}>
                            Belum Ditangani
                        </option>
                        <option value="sudah_ditangani" {{ old('status') === 'sudah_ditangani' ? 'selected' : '' }}>
                            Sudah Ditangani
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-divider" style="margin-top:35px;"></div>

            <div class="form-action" style="margin-top:10px;">
                <a href="{{ route('admin.tamu.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-next">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection