<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    /**
     * Menampilkan daftar riwayat pendaftaran.
     */
    public function index(Request $request)
    {
        // PERBAIKAN LOGIKA QUERY DI SINI
        $data = Pengajuan::where(function ($query) {
                // Kondisi 1: Progres pemasangan sudah selesai (INSTALLED)
                $query->where('progress_status', 'INSTALLED')
                      // Kondisi 2: ATAU status persetujuan ditolak (REJECTED)
                      ->orWhere('status', 'REJECTED');
            })
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('backend.Riwayat.index', compact('data'));
    }

    /**
     * Menampilkan detail riwayat.
     */
    public function show($id)
    {
        // PERBAIKAN LOGIKA QUERY DI SINI JUGA
        $data = Pengajuan::where('id', $id)
            ->where(function ($query) {
                $query->where('progress_status', 'INSTALLED')
                      ->orWhere('status', 'REJECTED');
            })
            ->firstOrFail();

        return view('backend.Riwayat.show', compact('data'));
    }
}