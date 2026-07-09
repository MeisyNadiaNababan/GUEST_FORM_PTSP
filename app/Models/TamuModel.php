<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TamuModel extends Model
{
    use HasFactory;

    protected $table = 'tamu_models';

    protected $fillable = [
        'nama',
        'tanggal_waktu',
        'instansi_perusahaan',
        'no_telepon',
        'alamat',
        'bertemu_dengan',
        'keperluan',
        'status',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    /* =====================================================
     |  ACCESSORS / HELPERS
     * ===================================================== */

    /**
     * Nomor pendaftaran/antrean, format: PTSP-{tahun}-{id 3 digit}
     * Contoh: PTSP-2026-001
     */
    public function getNomorPendaftaranAttribute(): string
    {
        $tahun = $this->created_at ? $this->created_at->format('Y') : date('Y');
        return 'PTSP-' . $tahun . '-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Label status yang enak dibaca, dipakai di badge.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'sudah_ditangani' ? 'Sudah Ditangani' : 'Belum Ditangani';
    }

    /**
     * Nama hari + tanggal + waktu dalam Bahasa Indonesia.
     * Contoh: Senin, 28 Oktober 2026 - 10:00 WIB
     */
    public function getTanggalWaktuIndoAttribute(): string
    {
        return self::formatTanggalIndo($this->tanggal_waktu) . ' WIB';
    }

    public static function formatTanggalIndo($datetime): string
    {
        if (! $datetime) {
            return '-';
        }

        $carbon = $datetime instanceof Carbon ? $datetime : Carbon::parse($datetime);

        $hari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $namaHari  = $hari[$carbon->format('l')];
        $namaBulan = $bulan[(int) $carbon->format('n')];

        return "{$namaHari}, {$carbon->format('d')} {$namaBulan} {$carbon->format('Y')} - {$carbon->format('H:i')}";
    }

    /* =====================================================
     |  SCOPES
     * ===================================================== */

    public function scopeHariIni($query)
    {
        return $query->whereDate('created_at', Carbon::today());
    }

    public function scopeCari($query, ?string $keyword)
    {
        if (! $keyword) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('instansi_perusahaan', 'like', "%{$keyword}%");
        });
    }
}
