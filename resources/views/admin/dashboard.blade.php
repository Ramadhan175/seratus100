@extends('layouts.admin')

@section('content')

<style>
    .dashboard-header {
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        border-radius: 18px;
    }

    .stat-card-modern {
        border-radius: 20px;
        padding: 25px;
        background: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.04);
        transition: 0.3s ease;
        border: 1px solid #f1f1f1;
    }

    .stat-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .card-glass {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #f1f1f1;
    }

    .table-modern thead {
        background: #f8fafc;
    }

    .table-modern tbody tr {
        transition: 0.2s ease;
    }

    .table-modern tbody tr:hover {
        background: #f1f5f9;
    }

    .badge-soft-success {
        background: #e6f7ef;
        color: #16a34a;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 400;
    }

    .badge-soft-warning {
        background: #fff4e5;
        color: #d97706;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 400;
    }

    .badge-soft-secondary {
        background: #eef2f7;
        color: #64748b;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 400;
    }
</style>

<!-- HEADER -->
<div class="dashboard-header d-flex justify-content-between align-items-center mb-4 p-4 shadow-sm">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <small class="text-muted">Ringkasan Pengaduan Sarana Sekolah</small>
    </div>
    <span class="px-3 py-2 rounded-pill bg-dark text-white small fw-semibold">
        Administrator
    </span>
</div>

<!-- STAT CARDS -->
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="stat-card-modern">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Total pengaduan</small>
                    <h2 class="fw-bold mt-2 mb-0">{{ $total ?? 0 }}</h2>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-card-list"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-modern">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Selesai</small>
                    <h2 class="fw-bold mt-2 mb-0">{{ $selesai ?? 0 }}</h2>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card-modern">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">Dalam Proses</small>
                    <h2 class="fw-bold mt-2 mb-0">{{ $diproses ?? 0 }}</h2>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card-modern">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">Menunggu</small>
                    <h2 class="fw-bold mt-2 mb-0">{{ $menunggu ?? 0 }}</h2>
                </div>
                <div class="stat-icon bg-secondary-subtle text-secondary">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- DATA TABLE -->
<div class="card-glass p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="fw-bold mb-0">Pengaduan Terbaru</h6>
        <a href="{{ route('admin.pengaduan.index') }}"
           class="btn btn-sm btn-outline-dark rounded-pill px-3">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle">
            <thead class="text-center">
                <tr>
                    <th width="5%">No</th>
                    <th>Pelapor</th>
                    <th>Isi Pengaduan</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @forelse($recent as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="fw-semibold">{{ $p->siswa->nama_lengkap ?? 'Anonim' }}</td>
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
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Selesai</span>
                        @elseif($p->status == 'diproses')
                            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">Dalam Proses</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">Menunggu</span>
                        @endif
                    </td>
                     <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
                                </small>
                            </td>
                    <td>
                        <a href="{{ route('admin.pengaduan.show', $p->id) }}"
                           class="btn btn-sm btn-dark rounded-pill px-3">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-muted text-center py-5">
                        Belum ada pengaduan terbaru
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
