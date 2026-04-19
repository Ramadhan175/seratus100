@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="row g-4">

        <!-- LEFT: DETAIL -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="fw-bold mb-1">Detail Pengaduan</h4>
                            <small class="text-muted">Informasi lengkap laporan siswa</small>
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
                            <label class="text-muted small">Pelapor</label>
                            <div class="fw-semibold">
                                {{ $pengaduan->siswa->nama_lengkap ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted small">Kategori</label>
                            <div>
                                <span class="badge bg-light text-dark border">
                                    {{ $pengaduan->kategori_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Lokasi</label>
                        <div class="fw-semibold">
                            {{ $pengaduan->lokasi }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Tanggal</label>
                        <div class="text-muted">
                            {{ $pengaduan->tanggal }}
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
                                 style="max-height:200px; object-fit:cover;">
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="text-muted small">Tanggapan/Admin Aspirasi</label>
                        @if($pengaduan->aspirasis->isEmpty())
                            <div class="p-3 bg-light rounded-3 mt-1">
                                Belum ada tanggapan.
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

                </div>
            </div>
        </div>

        <!-- RIGHT: UPDATE + ASPIRASI PANEL -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">Update Status</h6>

                    <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small">Status</label>
                            <select name="status" class="form-select">
                                <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-dark rounded-pill">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.pengaduan.index') }}"
                               class="btn btn-light rounded-pill">
                                &larr; Kembali
                            </a>
                        </div>

                    </form>

                    {{-- form tambah aspirasi --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3">Tambahkan Aspirasi</h6>
                    <form action="{{ route('admin.pengaduan.aspirasi.store', $pengaduan->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="isi" class="form-control" rows="4" placeholder="Tulis aspirasi...">{{ old('isi') }}</textarea>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-dark rounded-pill">Simpan Aspirasi</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
