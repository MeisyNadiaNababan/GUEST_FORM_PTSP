<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TamuModel;
use App\Imports\TamusImport;
use App\Exports\TamuTemplateExport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class TamuController extends Controller
{
    public function index(Request $request)
    {
        $query = TamuModel::query()->orderBy('tanggal_waktu', 'desc');

        // Cari nama / instansi
        $query->cari($request->search);

        // Rentang tanggal
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_waktu', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_waktu', '<=', $request->sampai);
        }

        // Status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $tamus = $query->paginate(5)->withQueryString();

        // ===== Widget "Tamu Hari Ini" / "Tamu Pada Tanggal Terpilih" =====
        $adaFilterTanggal = $request->filled('dari') || $request->filled('sampai');

        if ($adaFilterTanggal) {
            $queryWidget = TamuModel::query();

            if ($request->filled('dari')) {
                $queryWidget->whereDate('tanggal_waktu', '>=', $request->dari);
            }
            if ($request->filled('sampai')) {
                $queryWidget->whereDate('tanggal_waktu', '<=', $request->sampai);
            }

            $tamuHariIni      = $queryWidget->count();
            $labelTamuHariIni = 'Tamu Pada Tanggal Terpilih';
        } else {
            $tamuHariIni      = TamuModel::whereDate('tanggal_waktu', Carbon::today())->count();
            $labelTamuHariIni = 'Tamu Hari Ini';
        }

        $totalSemua       = TamuModel::count();
        $totalSudah       = TamuModel::where('status', 'sudah_ditangani')->count();
        $tingkatSelesai   = $totalSemua > 0 ? round(($totalSudah / $totalSemua) * 100) : 0;

        return view('admin.tamu.index', [
            'title'            => 'Data Tamu - PTSP Guest Form',
            'activeMenu'       => 'tamu',
            'tamus'            => $tamus,
            'tamuHariIni'      => $tamuHariIni,
            'labelTamuHariIni' => $labelTamuHariIni,
            'tingkatSelesai'   => $tingkatSelesai,
        ]);
    }

    /**
     * Toggle status tamu (Belum Ditangani <-> Sudah Ditangani) via AJAX.
     */
    public function toggleStatus(TamuModel $tamu)
    {
        $tamu->status = $tamu->status === 'sudah_ditangani' ? 'belum_ditangani' : 'sudah_ditangani';
        $tamu->save();

        return response()->json([
            'status'       => true,
            'new_status'   => $tamu->status,
            'status_label' => $tamu->status_label,
        ]);
    }

    /**
     * Tampilkan form tambah data tamu.
     */
    public function create()
    {
        return view('admin.tamu.create', [
            'title'      => 'Tambah Tamu - PTSP Guest Form',
            'activeMenu' => 'tamu',
        ]);
    }

    /**
     * Simpan data tamu baru (input manual).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'                => 'required|string|max:255',
            'instansi_perusahaan' => 'nullable|string|max:255',
            'no_telepon'          => 'required|string|max:20',
            'alamat'              => 'required|string',
            'keperluan'           => 'required|string',
            'bertemu_dengan'      => 'required|string|max:255',
            'status'              => 'required|in:sudah_ditangani,belum_ditangani',
            'tanggal_waktu'       => 'nullable|date',
        ]);

        $validated['tanggal_waktu'] = $request->filled('tanggal_waktu')
            ? Carbon::parse($request->tanggal_waktu)
            : now();

        TamuModel::create($validated);

        return redirect()->route('admin.tamu.index')->with('success', 'Data tamu berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail satu data tamu.
     */
    public function show(TamuModel $tamu)
    {
        return view('admin.tamu.show', [
            'title'      => 'Detail Tamu - PTSP Guest Form',
            'activeMenu' => 'tamu',
            't'          => $tamu,
        ]);
    }

    /**
     * Tampilkan form edit data tamu.
     */
    public function edit(TamuModel $tamu)
    {
        return view('admin.tamu.edit', [
            'title'      => 'Edit Tamu - PTSP Guest Form',
            'activeMenu' => 'tamu',
            't'          => $tamu,
        ]);
    }

    /**
     * Simpan perubahan data tamu.
     */
    public function update(Request $request, TamuModel $tamu)
    {
        $validated = $request->validate([
            'nama'                => 'required|string|max:255',
            'instansi_perusahaan' => 'nullable|string|max:255',
            'no_telepon'          => 'required|string|max:20',
            'alamat'              => 'required|string',
            'keperluan'           => 'required|string',
            'bertemu_dengan'      => 'required|string|max:255',
            'status'              => 'required|in:sudah_ditangani,belum_ditangani',
            'tanggal_waktu'       => 'required|date',
        ]);

        $tamu->update($validated);

        return redirect()->route('admin.tamu.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    /**
     * Hapus data tamu.
     */
    public function destroy(TamuModel $tamu)
    {
        $tamu->delete();

        return redirect()->route('admin.tamu.index')->with('success', 'Data tamu berhasil dihapus.');
    }

    /**
     * Export data tamu (sesuai filter aktif) ke PDF.
     * Membutuhkan package: composer require barryvdh/laravel-dompdf
     */
    public function exportPdf(Request $request)
    {
        $query = TamuModel::query()->orderBy('tanggal_waktu', 'desc');
        $query->cari($request->search);

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_waktu', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_waktu', '<=', $request->sampai);
        }
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $tamus = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.tamu.pdf', [
            'tamus'        => $tamus,
            'tanggalCetak' => Carbon::now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-tamu-ptsp-' . now()->format('Ymd-His') . '.pdf');
    }

    /* =====================================================================
     |  FITUR IMPORT EXCEL
     |  Membutuhkan package: composer require maatwebsite/excel
     |===================================================================== */

    /**
     * Tampilkan halaman form import Excel.
     */
    public function importForm()
    {
        return view('admin.tamu.import', [
            'title'      => 'Import Data Tamu - PTSP Guest Form',
            'activeMenu' => 'tamu',
        ]);
    }

    /**
     * Proses upload & import file Excel/CSV ke tabel tamu.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:5120', // maks 5MB
        ]);

        $import = new TamusImport();

        try {
            Excel::import($import, $request->file('file_excel'));
        } catch (ValidationException $e) {
            // Jika seluruh proses gagal karena error validasi tak tertangani
            return redirect()
                ->route('admin.tamu.import.form')
                ->with('error', 'Gagal memproses file: ' . $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.tamu.import.form')
                ->with('error', 'Terjadi kesalahan saat membaca file. Pastikan format file sesuai template. (' . $e->getMessage() . ')');
        }

        // Kumpulkan baris yang gagal (jika ada) untuk ditampilkan ke admin
        $errors = [];
        foreach ($import->failures() as $failure) {
            $errors[] = [
                'row'     => $failure->row(),
                'message' => implode(' ', $failure->errors()),
            ];
        }
        foreach ($import->errors() as $error) {
            $errors[] = [
                'row'     => '-',
                'message' => $error->getMessage(),
            ];
        }

        if (count($errors) > 0) {
            return redirect()
                ->route('admin.tamu.import.form')
                ->with('warning', 'Import selesai, namun ada beberapa baris yang gagal diproses.')
                ->with('import_errors', $errors);
        }

        return redirect()
            ->route('admin.tamu.index')
            ->with('success', 'Data tamu berhasil diimpor dari Excel.');
    }

    /**
     * Download file template Excel kosong (dengan contoh 1 baris) untuk diisi admin.
     */
    public function downloadTemplate()
    {
        return Excel::download(new TamuTemplateExport(), 'template-import-data-tamu.xlsx');
    }
}