<?php

namespace App\Http\Controllers\Direktur;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SpkHeader;

class PemasanganController extends Controller
{
    /**
     * Menampilkan daftar semua SPK yang sudah masuk tahap pemasangan.
     */
   public function index(Request $request)
    {
        // Ambil input dari form pencarian
        $search = $request->input('search');
        $status = $request->input('status');

        // Mulai query
        $query = SpkHeader::query()
            ->whereIn('status', ['disetujui', 'selesai'])
            ->orderByDesc('disetujui_at');

        // Terapkan filter jika ada input pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_spk', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%");
            });
        }

        // Terapkan filter jika ada status yang dipilih
        if ($status) {
            $query->where('status_teknis', $status);
        }

        // Eksekusi query dengan paginasi
        $data = $query->paginate(10);

        // Kirim data dan input pencarian kembali ke view
        return view('direktur.pemasangan.index', compact('data', 'search', 'status'));
    }

    /**
     * Menampilkan detail progres pengerjaan (log, foto, dll).
     */
    public function show($id)
    {
        // Muat data SPK beserta relasi ke log dan foto
        $row = SpkHeader::with(['rab.spko.pengajuan', 'logs', 'fotos'])
                ->findOrFail($id);
                
        return view('direktur.pemasangan.show', compact('row'));
    }
}