<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPengaduanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $pengaduans = Pengaduan::with(['siswa', 'kategoriRef'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('deskripsi', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('kategoriRef', function ($q) use ($search) {
                            $q->where('nama', 'like', "%{$search}%");
                        })
                        ->orWhereHas('siswa', function ($q) use ($search) {
                            $q->where('nama_lengkap', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();
        return view('admin.pengaduan.index', compact('pengaduans', 'search'));
    }

    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load(['siswa', 'kategoriRef', 'aspirasis.admin']);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        // hanya update status, aspirasi sekarang ditangani terpisah
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $pengaduan->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pengaduan.index')->with('success', 'Pengaduan diperbarui');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        $pengaduan->delete();
        return redirect()->route('admin.pengaduan.index')->with('success', 'Pengaduan berhasil dihapus');
    }

    /**
     * Simpan aspirasi/feedback terpisah untuk sebuah pengaduan.
     */
    public function storeAspirasi(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'isi' => 'required|string|max:2000',
        ]);

        $pengaduan->aspirasis()->create([
            'admin_id' => Auth::guard('admin')->id(),
            'isi' => $request->isi,
        ]);

        return back()->with('success', 'Aspirasi ditambahkan');
    }
}
