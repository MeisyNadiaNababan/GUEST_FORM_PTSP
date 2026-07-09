<?php

namespace App\Imports;

use App\Models\TamuModel;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class TamusImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{
    use SkipsFailures, SkipsErrors;

    /**
     * Ubah satu baris excel (setelah heading row) menjadi Model TamuModel.
     * Nama kolom heading otomatis di-lowercase & underscore oleh WithHeadingRow,
     * jadi header "Nama" / "nama" / "NAMA" semua akan menjadi key 'nama'.
     *
     * @param array $row
     */
    public function model(array $row)
    {
        // Lewati baris yang benar-benar kosong (misal baris kosong di akhir file)
        if (empty($row['nama']) && empty($row['no_telepon'])) {
            return null;
        }

        $status = strtolower(trim($row['status'] ?? ''));
        if (!in_array($status, ['sudah_ditangani', 'belum_ditangani'])) {
            $status = 'belum_ditangani';
        }

        $tanggalWaktu = now();
        if (!empty($row['tanggal_waktu'])) {
            try {
                // Dukung format tanggal Excel (numeric serial) maupun string biasa
                if (is_numeric($row['tanggal_waktu'])) {
                    $tanggalWaktu = Carbon::instance(
                        \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_waktu'])
                    );
                } else {
                    $tanggalWaktu = Carbon::parse($row['tanggal_waktu']);
                }
            } catch (\Throwable $e) {
                $tanggalWaktu = now();
            }
        }

        return new TamuModel([
            'nama'                => trim($row['nama']),
            'instansi_perusahaan' => $row['instansi_perusahaan'] ?? null,
            'no_telepon'          => (string) $row['no_telepon'],
            'alamat'              => $row['alamat'],
            'keperluan'           => $row['keperluan'],
            'bertemu_dengan'      => $row['bertemu_dengan'],
            'status'              => $status,
            'tanggal_waktu'       => $tanggalWaktu,
        ]);
    }

    /**
     * Aturan validasi per baris.
     */
    public function rules(): array
    {
        return [
            'nama'                => 'required|string|max:255',
            'no_telepon'          => 'required|max:20',
            'alamat'              => 'required|string',
            'keperluan'           => 'required|string',
            'bertemu_dengan'      => 'required|string|max:255',
            'instansi_perusahaan' => 'nullable|string|max:255',
            'status'              => 'nullable|in:sudah_ditangani,belum_ditangani,Sudah_Ditangani,Belum_Ditangani',
        ];
    }

    /**
     * Pesan error custom (opsional, biar lebih ramah dibaca admin).
     */
    public function customValidationMessages()
    {
        return [
            'nama.required'           => 'Nama tamu wajib diisi.',
            'no_telepon.required'     => 'No telepon wajib diisi.',
            'alamat.required'         => 'Alamat wajib diisi.',
            'keperluan.required'      => 'Keperluan wajib diisi.',
            'bertemu_dengan.required' => 'Kolom bertemu dengan wajib diisi.',
        ];
    }
}