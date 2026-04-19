<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::guard('siswa')->id();
        $recent = Pengaduan::with('kategoriRef')
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        return view('user.dashboard', compact('recent'));
    }

    public function index()
    {
        $userId = Auth::guard('siswa')->id();
        $pengaduans = Pengaduan::with('kategoriRef')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('user.index', compact('pengaduans'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('user.form', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'foto' => 'image|mimes:jpg,jpeg,png|max:2048',
            'tanggal' => 'required|date'
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::guard('siswa')->id(),
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'foto' => $fotoPath,
            'status' => 'menunggu',
            'tanggal' => $request->tanggal
        ]);

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dibuat');
    }

    public function edit(Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== Auth::guard('siswa')->id()) {
            abort(403);
        }
        $kategoris = Kategori::orderBy('nama')->get();

        return view('user.form', compact('pengaduan', 'kategoris'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== Auth::guard('siswa')->id()) {
            abort(403);
        }

        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'foto' => 'image|mimes:jpg,jpeg,png|max:2048',
            'tanggal' => 'required|date'
        ]);

        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($pengaduan->foto) {
                Storage::disk('public')->delete($pengaduan->foto);
            }

            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
            $pengaduan->foto = $fotoPath;
        }

        $pengaduan->update([
            'kategori_id' => $request->kategori_id,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diupdate');
    }

    public function show(Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== Auth::guard('siswa')->id()) {
            abort(403);
        }

        $pengaduan->load(['kategoriRef', 'aspirasis.admin']);
        return view('user.show', compact('pengaduan'));
    }

    public function destroy(Pengaduan $pengaduan)
    {
        if ($pengaduan->user_id !== Auth::guard('siswa')->id()) {
            abort(403);
        }

        // hapus foto jika ada
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        $pengaduan->delete();

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus');
    }
}
