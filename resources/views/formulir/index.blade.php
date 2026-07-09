@extends('layouts.app')

@section('content')
<div class="formulir-page">
    <div class="container-fluid px-4 py-5" style="max-width:800px; margin:0 auto;">

        <div class="text-center mb-4">
            <h2 class="fw-bold">FORMULIR TAMU/GUEST FORM</h2>
            <p class="text-muted">Silakan lengkapi data kunjungan Anda secara akurat.</p>
        </div>

        {{-- STEPPER --}}
        <div class="stepper-card mb-4">
            <div class="d-flex justify-content-between">
                <div class="step-item" id="stepIndicator1">
                    <div class="step-circle active">1</div>
                    <div class="step-label active">Isi Data</div>
                </div>
                <div class="step-item" id="stepIndicator2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Konfirmasi</div>
                </div>
                <div class="step-item" id="stepIndicator3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formTamu" action="{{ route('formulir.store') }}" method="POST">
            @csrf

            {{-- ===================== STEP 1: ISI DATA ===================== --}}
            <div class="form-card" id="formStep1">
                <h5 class="form-card-title">
                    <span class="bar"></span> Informasi Identitas
                </h5>
                <p class="text-muted small mb-4">Identitas ini akan dicatat dalam buku tamu digital kami.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control"
                               placeholder="Contoh: Budi Santoso" value="{{ old('nama') }}" required>
                        <div class="invalid-feedback" id="err_nama"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hari, Tanggal &amp; Waktu</label>
                        <input type="datetime-local" name="tanggal_waktu" id="tanggal_waktu" class="form-control"
                               value="{{ old('tanggal_waktu') }}" required>
                        <div class="invalid-feedback" id="err_tanggal_waktu"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Instansi / Perusahaan</label>
                        <input type="text" name="instansi_perusahaan" id="instansi_perusahaan" class="form-control"
                               placeholder="Nama instansi atau perusahaan" value="{{ old('instansi_perusahaan') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="no_telepon" id="no_telepon" class="form-control"
                               placeholder="0812xxxxxxx" value="{{ old('no_telepon') }}" required>
                        <div class="invalid-feedback" id="err_no_telepon"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" id="alamat" class="form-control"
                               placeholder="Alamat domisili saat ini" value="{{ old('alamat') }}" required>
                        <div class="invalid-feedback" id="err_alamat"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Bertemu Dengan</label>
                        <input type="text" name="bertemu_dengan" id="bertemu_dengan" class="form-control"
                               placeholder="Nama pejabat atau staf yang ingin ditemui" value="{{ old('bertemu_dengan') }}" required>
                        <div class="invalid-feedback" id="err_bertemu_dengan"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Keperluan</label>
                        <textarea name="keperluan" id="keperluan" rows="3" class="form-control"
                                  placeholder="Jelaskan secara singkat tujuan kedatangan Anda" required>{{ old('keperluan') }}</textarea>
                        <div class="invalid-feedback" id="err_keperluan"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('landing') }}" class="btn btn-light-ptsp">Batal</a>
                    <button type="button" id="btnLanjut" class="btn btn-primary-ptsp">Selanjutnya <i class="bi bi-arrow-right"></i></button>
                </div>
            </div>

            {{-- Pemberitahuan keamanan hanya tampil di Step 1 --}}
            <div class="alert-info-ptsp mt-4" id="formStep1Notice">
                <i class="bi bi-info-circle"></i>
                <div>
                    <strong>Pemberitahuan Keamanan</strong>
                    Data yang Anda masukkan terlindungi oleh sistem keamanan terenkripsi dan hanya akan digunakan
                    untuk keperluan pendataan tamu resmi di lingkungan PTSP Digital sesuai dengan peraturan yang berlaku.
                </div>
            </div>

            {{-- ===================== STEP 2: KONFIRMASI ===================== --}}
            <div class="form-card d-none" id="formStep2">
                <h5 class="form-card-title">Ringkasan Data Tamu</h5>
                <p class="text-muted small mb-4">Harap tinjau kembali informasi di bawah ini sebelum mengirimkan formulir.</p>

                <hr class="ringkasan-divider">

                <h6 class="ringkasan-subtitle"><i class="bi bi-person-fill"></i> Informasi Pribadi</h6>

                <div class="ringkasan-box">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="ringkasan-label">Nama</div>
                            <div class="ringkasan-value" id="ring_nama">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="ringkasan-label">Hari, Tanggal &amp; Waktu</div>
                            <div class="ringkasan-value" id="ring_tanggal_waktu">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="ringkasan-label">Nomor Telepon</div>
                            <div class="ringkasan-value" id="ring_no_telepon">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="ringkasan-label">Instansi / Perusahaan</div>
                            <div class="ringkasan-value" id="ring_instansi">-</div>
                        </div>
                        <div class="col-12">
                            <div class="ringkasan-label">Bertemu Dengan</div>
                            <div class="ringkasan-value" id="ring_bertemu">-</div>
                        </div>
                        <div class="col-12">
                            <div class="ringkasan-label">Alamat</div>
                            <div class="ringkasan-value" id="ring_alamat">-</div>
                        </div>
                        <div class="col-12">
                            <div class="ringkasan-label">Keperluan</div>
                            <div class="ringkasan-value" id="ring_keperluan">-</div>
                        </div>
                    </div>
                </div>

                <div class="alert-danger-ptsp mt-3">
                    <i class="bi bi-info-circle"></i>
                    Dengan menekan tombol simpan, saya menyatakan bahwa data di atas adalah benar dan dapat
                    dipertanggungjawabkan sesuai dengan peraturan yang berlaku.
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <button type="button" id="btnKembali" class="btn btn-outline-ptsp"><i class="bi bi-pencil"></i> Kembali / Ubah Data</button>
                    <button type="submit" id="btnSimpan" class="btn btn-primary-ptsp"><i class="bi bi-send"></i> Simpan &amp; Kirim</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script src="{{ asset('js/formulir.js') }}"></script>
@endsection
