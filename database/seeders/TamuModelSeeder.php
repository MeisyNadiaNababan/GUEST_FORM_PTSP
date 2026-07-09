<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TamuModel;
use Carbon\Carbon;

class TamuModelSeeder extends Seeder
{
    public function run(): void
    {
        $dummy = [
            ['nama' => 'Bambang Susilo', 'instansi_perusahaan' => 'PT Teknologi Maju', 'alamat' => 'Jl. Sudirman No. 123, Jakarta', 'keperluan' => 'Koordinasi tindak lanjut permohonan IMB', 'bertemu_dengan' => 'Bpk. Ahmad (Kabid Perizinan)', 'jam' => '09:15', 'status' => 'sudah_ditangani'],
            ['nama' => 'Siti Aminah', 'instansi_perusahaan' => 'Dinas Pendidikan', 'alamat' => 'Jl. Gatot Subroto Kav. 40', 'keperluan' => 'Konsultasi standar pelayanan', 'bertemu_dengan' => 'Ibu Maya (Kasi Pelayanan)', 'jam' => '09:45', 'status' => 'belum_ditangani'],
            ['nama' => 'Rudi Hermawan', 'instansi_perusahaan' => 'Pribadi', 'alamat' => 'Perum Indah Permai Blok C/12', 'keperluan' => 'Pengambilan dokumen', 'bertemu_dengan' => 'Bagian Loket 4', 'jam' => '10:20', 'status' => 'sudah_ditangani'],
            ['nama' => 'Dewi Sartika', 'instansi_perusahaan' => 'Yayasan Sehat Bersama', 'alamat' => 'Jl. Melati No. 5, Bandung', 'keperluan' => 'Permohonan izin sanitasi', 'bertemu_dengan' => 'Bpk. Ahmad (Kabid Perizinan)', 'jam' => '11:05', 'status' => 'sudah_ditangani'],
            ['nama' => 'Hendra Kusuma', 'instansi_perusahaan' => 'PT Indo Logistik', 'alamat' => 'Kawasan Industri Jababeka II', 'keperluan' => 'Laporan pajak daerah', 'bertemu_dengan' => 'Ibu Linda (Bagian Keuangan)', 'jam' => '11:30', 'status' => 'belum_ditangani'],
        ];

        foreach ($dummy as $d) {
            TamuModel::create([
                'nama'                => $d['nama'],
                'tanggal_waktu'       => Carbon::today()->setTimeFromTimeString($d['jam']),
                'instansi_perusahaan' => $d['instansi_perusahaan'],
                'no_telepon'          => '0812' . rand(10000000, 99999999),
                'alamat'              => $d['alamat'],
                'bertemu_dengan'      => $d['bertemu_dengan'],
                'keperluan'           => $d['keperluan'],
                'status'              => $d['status'],
            ]);
        }
    }
}
