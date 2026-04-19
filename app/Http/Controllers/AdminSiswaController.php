<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminSiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::latest()->get();

        return view('admin.siswa.index', compact('siswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'required|string|max:50|unique:siswa,nisn',
            'nama_lengkap' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Siswa::create([
            'nisn' => $validated['nisn'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Akun siswa berhasil dibuat.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nisn' => 'required|string|max:50|unique:siswa,nisn,' . $siswa->id,
            'nama_lengkap' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $payload = [
            'nisn' => $validated['nisn'],
            'nama_lengkap' => $validated['nama_lengkap'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $siswa->update($payload);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Akun siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->pengaduans()->exists()) {
            return redirect()->route('admin.siswa.index')
                ->with('error', 'Akun siswa tidak bisa dihapus karena sudah memiliki pengaduan.');
        }

        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Akun siswa berhasil dihapus.');
    }
}
