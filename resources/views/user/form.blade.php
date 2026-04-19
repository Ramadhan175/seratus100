<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($pengaduan) ? 'Edit Pengaduan' : 'Buat Pengaduan' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .modern-card {
            border-radius: 18px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .modern-header {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 1.5rem 2rem;
        }

        .modern-body {
            padding: 2rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 14px;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
            border-color: #6366f1;
        }

        .btn-primary {
            background: #4f46e5;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-light {
            border-radius: 10px;
        }

        .page-title {
            font-weight: 600;
            font-size: 20px;
            color: #111827;
        }

        .page-subtitle {
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>

<!-- NAVBAR CLEAN -->
<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold text-dark" href="{{ route('siswa.pengaduan.index') }}">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card modern-card">

                <!-- HEADER -->
                <div class="modern-header">
                    <div class="page-title">
                        {{ isset($pengaduan) ? 'Edit Pengaduan' : 'Buat Pengaduan Baru' }}
                    </div>
                    <div class="page-subtitle">
                        Silakan isi detail laporan dengan jelas
                    </div>
                </div>

                <!-- BODY -->
                <div class="modern-body">

                    <form action="{{ isset($pengaduan) ? route('siswa.pengaduan.update', $pengaduan->id) : route('siswa.pengaduan.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @if(isset($pengaduan))
                            @method('PUT')
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
                                <option value="">Pilih kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ (string) old('kategori_id', $pengaduan->kategori_id ?? '') === (string) $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Jelaskan masalah secara detail...">{{ old('deskripsi', $pengaduan->deskripsi ?? '') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Lokasi</label>
                            <input type="text"
                                   name="lokasi"
                                   class="form-control @error('lokasi') is-invalid @enderror"
                                   placeholder="Contoh: Ruang Kelas 12A"
                                   value="{{ old('lokasi', $pengaduan->lokasi ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tanggal Kejadian</label>
                            <input type="date"
                                   name="tanggal"
                                   class="form-control @error('tanggal') is-invalid @enderror"
                                   value="{{ old('tanggal', $pengaduan->tanggal ?? date('Y-m-d')) }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Foto Bukti (Opsional)</label>
                            <input type="file"
                                   name="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/*">

                            @if(!empty($pengaduan->foto))
                                <div class="mt-3">
                                    <img src="{{ asset('storage/' . $pengaduan->foto) }}"
                                         class="img-fluid rounded"
                                         style="max-width: 180px;">
                                </div>
                            @endif
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($pengaduan) ? 'Update Pengaduan' : 'Kirim Pengaduan' }}
                            </button>
                            <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-light">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
