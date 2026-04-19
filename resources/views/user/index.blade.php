@extends('layouts.siswa')

@section('content')
<style>
.page-shell{
    background: linear-gradient(180deg, #ffffff, #f8fafc);
    border-radius: 22px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06);
}

.table-card{
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 12px 35px rgba(15, 23, 42, 0.05);
}

.status-badge{
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
}

.status-waiting{
    background: #eef2f7;
    color: #64748b;
}

.status-process{
    background: #fff4e5;
    color: #d97706;
}

.status-done{
    background: #e8f7ee;
    color: #15803d;
}
</style>

<div class="container mt-4">
    <div class="page-shell p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <h3 class="fw-bold mb-1">Index Pengaduan Siswa</h3>
                <p class="text-muted mb-0">Semua laporan yang pernah Anda kirim tampil di halaman ini.</p>
            </div>
            <a href="{{ route('siswa.pengaduan.create') }}" class="btn btn-dark rounded-pill px-4">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pengaduan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">{{ session('success') }}</div>
    @endif

    <div class="table-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Pengaduan</h5>
                <small class="text-muted">{{ $pengaduans->count() }} laporan ditemukan</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-center text-secondary">
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse($pengaduans as $pengaduan)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $pengaduan->kategori_label }}</span>
                            </td>
                            <td style="max-width: 280px;">
                                {{ \Illuminate\Support\Str::limit($pengaduan->deskripsi, 90) }}
                            </td>
                            <td>{{ $pengaduan->lokasi }}</td>
                            <td>{{ \Carbon\Carbon::parse($pengaduan->tanggal)->format('d M Y') }}</td>
                            <td>
                                @if($pengaduan->status === 'selesai')
                                    <span class="status-badge status-done">Selesai</span>
                                @elseif($pengaduan->status === 'diproses')
                                    <span class="status-badge status-process">Diproses</span>
                                @else
                                    <span class="status-badge status-waiting">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <a href="{{ route('siswa.pengaduan.show', $pengaduan->id) }}" class="btn btn-sm btn-dark rounded-pill px-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('siswa.pengaduan.edit', $pengaduan->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('siswa.pengaduan.destroy', $pengaduan->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-muted">Belum ada pengaduan yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
