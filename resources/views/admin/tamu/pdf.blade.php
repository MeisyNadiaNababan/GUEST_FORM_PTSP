<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        h2 { margin-bottom: 2px; color: #1565c0; }
        p.subtitle { margin-top: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #eaf4fd; color: #1565c0; text-transform: uppercase; font-size: 9px; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 9px; }
        .badge.sudah { background:#e8f5e9; color:#2e7d32; }
        .badge.belum { background:#fff3e0; color:#e65100; }
    </style>
</head>
<body>
    <h2>PTSP Guest Form - Data Tamu</h2>
    <p class="subtitle">Dicetak pada: {{ $tanggalCetak->format('d M Y H:i') }} WIB</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal/Waktu</th>
                <th>Nama</th>
                <th>Instansi</th>
                <th>Alamat</th>
                <th>Keperluan</th>
                <th>Bertemu Dengan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tamus as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal_waktu)->format('d/m/Y H:i') }}</td>
                <td>{{ $t->nama }}</td>
                <td>{{ $t->instansi_perusahaan ?? '-' }}</td>
                <td>{{ $t->alamat }}</td>
                <td>{{ $t->keperluan }}</td>
                <td>{{ $t->bertemu_dengan }}</td>
                <td>
                    <span class="badge {{ $t->status === 'sudah_ditangani' ? 'sudah' : 'belum' }}">
                        {{ $t->status === 'sudah_ditangani' ? 'Sudah Ditangani' : 'Belum Ditangani' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
