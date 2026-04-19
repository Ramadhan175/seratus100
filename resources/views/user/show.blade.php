@extends('layouts.siswa')

@section('content')

<div class="container-fluid">

    <div class="row g-4">

        <!-- DETAIL PENGADUAN -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1">Detail Pengaduan</h4>
                            <small class="text-muted">Informasi lengkap laporan Anda</small>
                        </div>

                        @if($pengaduan->status == 'selesai')
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                Selesai
                            </span>
                        @elseif($pengaduan->status == 'diproses')
                            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                Diproses
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                                Menunggu
                            </span>
                        @endif
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Kategori</label>
                            <div>
                                <span class="badge bg-light text-dark border">
                                    {{ $pengaduan->kategori_label }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal</label>
                            <div class="text-muted">
                                {{ \Carbon\Carbon::parse($pengaduan->tanggal)->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Lokasi</label>
                        <div class="fw-semibold">
                            {{ $pengaduan->lokasi }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small">Isi Pengaduan</label>
                        <div class="p-3 bg-light rounded-3 mt-1">
                            {{ $pengaduan->deskripsi }}
                        </div>
                    </div>

                    @if($pengaduan->foto)
                    <div class="mb-4">
                        <label class="text-muted small">Foto Bukti</label>
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $pengaduan->foto) }}"
                                 class="img-fluid rounded-4 shadow-sm"
                                 style="max-height:300px; object-fit:cover;">
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="text-muted small">Tanggapan/Admin</label>
                        @if($pengaduan->aspirasis->isEmpty())
                            <div class="p-3 bg-light rounded-3 mt-1">
                                Belum ada tanggapan dari admin.
                            </div>
                        @else
                            <div class="list-group mt-1">
                                @foreach($pengaduan->aspirasis as $asp)
                                    <div class="p-3 bg-light rounded-3 mt-1">
                                        <p class="mb-1">{{ $asp->isi }}</p>
                                        <small class="d-block text-muted">
                                            Oleh: {{ $asp->admin->nama ?? $asp->admin->username ?? 'Admin' }}
                                        </small>
                                        <small class="text-muted">{{ $asp->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.us') }}"
                           class="btn btn-light rounded-pill">
                            &larr; Kembali ke Dashboard
                        </a>

                        <a href="{{ route('siswa.pengaduan.edit', $pengaduan->id) }}"
                           class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form action="{{ route('siswa.pengaduan.destroy', $pengaduan->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
