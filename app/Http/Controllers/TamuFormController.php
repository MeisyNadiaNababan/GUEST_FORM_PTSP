<?php

namespace App\Http\Controllers;

use App\Models\TamuModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TamuFormController extends Controller
{
    /**
     * Tampilkan formulir tamu (step 1 & 2 ada di halaman yang sama, ditoggle via JS).
     */
    public function create()
    {
        return view('formulir.index', [
            'title' => 'Formulir Tamu - PTSP Guest Form',
        ]);
    }

    /**
     * Simpan data tamu (dipanggil saat tombol "Simpan & Kirim" pada step 3 Konfirmasi).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'                 => 'required|string|max:255',
            'tanggal_waktu'        => 'required|date',
            'instansi_perusahaan'  => 'nullable|string|max:255',
            'no_telepon'           => 'required|string|max:20',
            'alamat'               => 'required|string',
            'bertemu_dengan'       => 'required|string|max:255',
            'keperluan'            => 'required|string',
        ], [
            'nama.required'           => 'Nama wajib diisi.',
            'tanggal_waktu.required'  => 'Hari, tanggal & waktu wajib diisi.',
            'no_telepon.required'     => 'Nomor telepon wajib diisi.',
            'alamat.required'         => 'Alamat wajib diisi.',
            'bertemu_dengan.required' => 'Kolom bertemu dengan wajib diisi.',
            'keperluan.required'      => 'Keperluan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('open_step', 1);
        }

        $tamu = TamuModel::create([
            'nama'                => $request->nama,
            'tanggal_waktu'       => $request->tanggal_waktu,
            'instansi_perusahaan' => $request->instansi_perusahaan,
            'no_telepon'          => $request->no_telepon,
            'alamat'              => $request->alamat,
            'bertemu_dengan'      => $request->bertemu_dengan,
            'keperluan'           => $request->keperluan,
            'status'              => 'belum_ditangani',
        ]);

        return redirect()->route('formulir.selesai', $tamu->id);
    }

    /**
     * Halaman "Data Berhasil Terkirim!" (step 3 - Selesai).
     */
    public function selesai(TamuModel $tamu)
    {
        return view('formulir.selesai', [
            'title' => 'Pendaftaran Berhasil - PTSP Guest Form',
            'tamu'  => $tamu,
        ]);
    }
}