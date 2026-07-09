@extends('layouts.admin')

@section('content')
<div class="tamu-page">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="breadcrumb-small text-muted">
                Admin &gt; <a href="{{ route('admin.tamu.index') }}" class="text-decoration-none">Data Tamu</a> &gt;
                <span class="text-primary">Detail</span>
            </div>
            <h3 class="fw-bold mb-0">Detail Data Tamu</h3>
        </div>
        <a href="{{ route('admin.tamu.index') }}" class="btn-export-pdf">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @include('partials.flash-message')

    <div class="detail-card-v2">

        {{-- HEADER --}}
        <div class="detail-header-v2">
            <div class="detail-header-v2-bg"></div>
            <div class="detail-header-v2-content">
                <div class="d-flex align-items-center gap-3">
                    <div class="detail-avatar-v2">{{ \Illuminate\Support\Str::substr($t->nama, 0, 1) }}</div>
                    <div>
                        <h4 class="fw-bold mb-1 text-white">{{ $t->nama }}</h4>
                        <span class="detail-subtitle-v2">
                            <i class="bi bi-building"></i> {{ $t->instansi_perusahaan ?? 'Tidak ada instansi' }}
                        </span>
                    </div>
                </div>
                <span class="status-pill {{ $t->status === 'sudah_ditangani' ? 'sudah' : 'belum' }}">
                    <i class="bi {{ $t->status === 'sudah_ditangani' ? 'bi-check-circle-fill' : 'bi-clock-fill' }}"></i>
                    {{ $t->status === 'sudah_ditangani' ? 'Sudah Ditangani' : 'Belum Ditangani' }}
                </span>
            </div>
        </div>

        {{-- ISI DETAIL --}}
        <div class="detail-body-v2">
            <div class="detail-grid">

                <div class="detail-field">
                    <div class="detail-field-icon icon-blue"><i class="bi bi-calendar-event"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">Tanggal / Waktu</span>
                        <span class="detail-field-value">{{ \Carbon\Carbon::parse($t->tanggal_waktu)->format('d M Y, H:i') }}</span>
                    </div>
                </div>

                <div class="detail-field">
                    <div class="detail-field-icon icon-purple"><i class="bi bi-person-badge"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">Bertemu Dengan</span>
                        <span class="detail-field-value">{{ $t->bertemu_dengan }}</span>
                    </div>
                </div>

                <div class="detail-field">
                    <div class="detail-field-icon icon-green"><i class="bi bi-telephone"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">No Telepon</span>
                        <span class="detail-field-value">{{ $t->no_telepon ?? '-' }}</span>
                    </div>
                </div>

                <div class="detail-field">
                    <div class="detail-field-icon icon-orange"><i class="bi bi-building"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">Instansi / Perusahaan</span>
                        <span class="detail-field-value">{{ $t->instansi_perusahaan ?? '-' }}</span>
                    </div>
                </div>

                <div class="detail-field">
                    <div class="detail-field-icon icon-blue"><i class="bi bi-person"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">Nama Tamu</span>
                        <span class="detail-field-value">{{ $t->nama }}</span>
                    </div>
                </div>

                <div class="detail-field detail-field-full">
                    <div class="detail-field-icon icon-red"><i class="bi bi-geo-alt"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">Alamat</span>
                        <span class="detail-field-value">{{ $t->alamat }}</span>
                    </div>
                </div>

                <div class="detail-field detail-field-full">
                    <div class="detail-field-icon icon-purple"><i class="bi bi-chat-left-text"></i></div>
                    <div class="detail-field-text">
                        <span class="detail-field-label">Keperluan</span>
                        <span class="detail-field-value">{{ $t->keperluan }}</span>
                    </div>
                </div>

            </div>

            <div class="detail-actions">
                <a href="{{ route('admin.tamu.edit', $t->id) }}" class="btn-aksi-lg btn-aksi-lg-edit">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </a>
                <form action="{{ route('admin.tamu.destroy', $t->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data tamu &quot;{{ $t->nama }}&quot;? Data yang dihapus tidak dapat dikembalikan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-aksi-lg btn-aksi-lg-delete">
                        <i class="bi bi-trash"></i> Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
    .detail-card-v2 {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
        border: 1px solid #eef0f4;
    }

    .detail-header-v2 {
        position: relative;
        padding: 32px;
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 55%, #3b82f6 100%);
        overflow: hidden;
    }

    .detail-header-v2-bg {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 90% 10%, rgba(255,255,255,0.12) 0%, transparent 55%),
                           radial-gradient(circle at 10% 100%, rgba(255,255,255,0.08) 0%, transparent 45%);
        pointer-events: none;
    }

    .detail-header-v2-content {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .detail-avatar-v2 {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 700;
        backdrop-filter: blur(4px);
    }

    .detail-subtitle-v2 {
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .status-pill.sudah {
        background: #dcfce7;
        color: #15803d;
    }

    .status-pill.belum {
        background: #fef3c7;
        color: #b45309;
    }

    .detail-body-v2 {
        padding: 28px 32px 32px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .detail-field-full {
        grid-column: 1 / -1;
    }

    .detail-field {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #eef1f5;
        transition: box-shadow 0.15s ease, transform 0.15s ease;
    }

    .detail-field:hover {
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        transform: translateY(-1px);
    }

    .detail-field-icon {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: #fff;
    }

    .icon-blue   { background: #3b82f6; }
    .icon-purple { background: #8b5cf6; }
    .icon-green  { background: #22c55e; }
    .icon-orange { background: #f97316; }
    .icon-red    { background: #ef4444; }

    .detail-field-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .detail-field-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #94a3b8;
        font-weight: 600;
    }

    .detail-field-value {
        font-size: 0.98rem;
        font-weight: 600;
        color: #1e293b;
        word-break: break-word;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #eef1f5;
    }

    .btn-aksi-lg {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: filter 0.15s ease, transform 0.1s ease;
    }

    .btn-aksi-lg:active { transform: scale(0.98); }

    .btn-aksi-lg-edit {
        background: #fef3c7;
        color: #92400e;
    }
    .btn-aksi-lg-edit:hover { filter: brightness(0.96); color: #92400e; }

    .btn-aksi-lg-delete {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-aksi-lg-delete:hover { filter: brightness(0.96); }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
        .detail-header-v2-content { flex-direction: column; align-items: flex-start; }
    }
</style>
@endpush
@endsection