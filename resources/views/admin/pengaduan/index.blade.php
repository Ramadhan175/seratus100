@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">

    <!-- LEFT: TITLE -->
    <div>
        <h4 class="fw-bold mb-1 text-dark">Data Pengaduan</h4>
        <small class="text-muted">Daftar laporan pengaduan dari siswa</small>
    </div>

    <!-- RIGHT: SEARCH -->
    <form class="d-flex align-items-center gap-2" method="GET" action="{{ route('admin.pengaduan.index') }}">

        <div class="position-relative">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input
                type="text"
                name="search"
                class="form-control rounded-pill ps-5 pe-4 shadow-sm border-0 bg-light"
                style="height:42px; min-width:250px;"
                placeholder="Cari pengaduan..."
                value="{{ $search ?? '' }}">
        </div>

        <button type="submit" class="btn btn-dark rounded-pill px-4 shadow-sm" style="height:42px;">
            Cari
        </button>

        <a href="{{ route('admin.pengaduan.index') }}"
           class="btn btn-light rounded-pill px-4 shadow-sm border"
           style="height:42px;">
            Reset
        </a>
    </form>

</div>

            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead>
                        <tr class="text-secondary text-center">
                            <th>No</th>
                            <th>Pelapor</th>
                            <th>Isi Pengaduan</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse($pengaduans as $i => $p)
                        <tr class="border-bottom">
                            <td class="fw-semibold">{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-semibold">
                                    {{ $p->siswa->nama_lengkap ?? '-' }}
                                </div>
                            </td>
                            <td class="text-muted" style="max-width: 250px;">
                                {{ \Illuminate\Support\Str::limit($p->deskripsi, 80) }}
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $p->kategori_label }}
                                </span>
                            </td>
                            <td>
                                @if($p->status == 'selesai')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                        Selesai
                                    </span>
                                @elseif($p->status == 'diproses')
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                        Proses
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted">{{ $p->tanggal }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.pengaduan.show', $p->id) }}"
                                   class="btn btn-sm btn-dark rounded-pill px-3 shadow-sm me-2">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('admin.pengaduan.destroy', $p->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <h6 class="fw-semibold">Belum ada pengaduan</h6>
                                    <small>Data pengaduan akan muncul di sini</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
