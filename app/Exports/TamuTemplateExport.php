<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TamuTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    /**
     * Baris contoh agar admin tahu format yang benar.
     */
    public function array(): array
    {
        return [
            [
                'Budi Santoso',
                'PT Maju Jaya',
                '081234567890',
                'Jl. Merdeka No. 10, Jakarta',
                'Mengurus perizinan usaha',
                'Bagian Perizinan',
                'belum_ditangani',
                '2026-07-09 09:00',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'nama',
            'instansi_perusahaan',
            'no_telepon',
            'alamat',
            'keperluan',
            'bertemu_dengan',
            'status',
            'tanggal_waktu',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22,
            'B' => 22,
            'C' => 16,
            'D' => 30,
            'E' => 28,
            'F' => 20,
            'G' => 18,
            'H' => 18,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}