@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Buat Akun Siswa</h4>
                    <small class="text-muted d-block mb-4">Admin dapat membuat akun login untuk siswa baru.</small>

                    <form action="{{ route('admin.siswa.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror"
                                value="{{ old('nisn') }}" placeholder="Masukkan NISN">
                            @error('nisn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama siswa">
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 6 karakter">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Ulangi password">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark rounded-pill">Buat Akun</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1">Daftar Akun Siswa</h4>
                            <small class="text-muted">Akun yang bisa dipakai login oleh siswa.</small>
                        </div>
                        <span class="badge bg-dark rounded-pill">{{ $siswas->count() }} akun</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th width="10%">No</th>
                                    <th>NISN</th>
                                    <th>Nama</th>
                                    <th>Role</th>
                                    <th width="28%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswas as $index => $siswa)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" value="{{ $siswa->nisn }}" form="siswa-update-{{ $siswa->id }}" name="nisn">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" value="{{ $siswa->nama_lengkap }}" form="siswa-update-{{ $siswa->id }}" name="nama_lengkap">
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $siswa->role }}</span></td>
                                        <td>
                                            <form id="siswa-update-{{ $siswa->id }}" action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="password" value="">
                                                <input type="hidden" name="password_confirmation" value="">
                                                <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill">Update</button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-bs-toggle="collapse" data-bs-target="#password-{{ $siswa->id }}">
                                                Password
                                            </button>
                                            <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus akun siswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <tr class="collapse" id="password-{{ $siswa->id }}">
                                        <td></td>
                                        <td colspan="4">
                                            <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" class="row g-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="nisn" value="{{ $siswa->nisn }}">
                                                <input type="hidden" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}">
                                                <div class="col-md-5">
                                                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Password baru">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Konfirmasi password">
                                                </div>
                                                <div class="col-md-2 d-grid">
                                                    <button type="submit" class="btn btn-sm btn-dark rounded-pill">Simpan</button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada akun siswa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
