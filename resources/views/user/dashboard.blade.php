@extends('layouts.siswa')

@section('content')

<style>
.dashboard-header{
    background: linear-gradient(135deg,#ffffff,#f8fafc);
    border-radius:18px;
}

.stat-card-modern{
    border-radius:20px;
    padding:25px;
    background:white;
    box-shadow:0 8px 25px rgba(0,0,0,0.04);
    border:1px solid #f1f1f1;
    transition:.3s;
}

.stat-card-modern:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
}

.stat-icon{
    width:50px;
    height:50px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
}

.card-glass{
    background:white;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    border:1px solid #f1f1f1;
}

.table-modern thead{
    background:#f8fafc;
}

.table-modern tbody tr:hover{
    background:#f1f5f9;
}

.badge-soft-success{
    background:#e6f7ef;
    color:#16a34a;
    padding:6px 12px;
    border-radius:20px;
}

.badge-soft-warning{
    background:#fff4e5;
    color:#d97706;
    padding:6px 12px;
    border-radius:20px;
}

.badge-soft-secondary{
    background:#eef2f7;
    color:#64748b;
    padding:6px 12px;
    border-radius:20px;
}
</style>


<div class="container mt-4">

<!-- HEADER -->
<div class="dashboard-header d-flex justify-content-between align-items-center mb-4 p-4 shadow-sm">

<div>
<h4 class="fw-bold mb-1">
Halo, {{ auth()->guard('siswa')->user()->nama_lengkap }}
</h4>

<small class="text-muted">
Ringkasan pengaduan sarana sekolah
</small>
</div>

<div class="d-flex gap-2">

<a href="{{ route('siswa.pengaduan.create') }}"
class="btn btn-dark rounded-pill px-3">
<i class="bi bi-plus"></i> Buat Pengaduan
</a>

</div>

</div>


<!-- STAT CARD -->
<div class="row g-4 mb-4">

<div class="col-md-4">
<div class="stat-card-modern">

<div class="d-flex justify-content-between align-items-center">

<div>
<small class="text-muted">Total Pengaduan</small>
<h2 class="fw-bold mt-2 mb-0">
{{ $recent->count() }}
</h2>
</div>

<div class="stat-icon bg-primary-subtle text-primary">
<i class="bi bi-card-list"></i>
</div>

</div>

</div>
</div>


<div class="col-md-4">
<div class="stat-card-modern">

<div class="d-flex justify-content-between align-items-center">

<div>
<small class="text-muted">Diproses</small>
<h2 class="fw-bold mt-2 mb-0 text-warning">
{{ $recent->where('status','diproses')->count() }}
</h2>
</div>

<div class="stat-icon bg-warning-subtle text-warning">
<i class="bi bi-hourglass-split"></i>
</div>

</div>

</div>
</div>


<div class="col-md-4">
<div class="stat-card-modern">

<div class="d-flex justify-content-between align-items-center">

<div>
<small class="text-muted">Selesai</small>
<h2 class="fw-bold mt-2 mb-0 text-success">
{{ $recent->where('status','selesai')->count() }}
</h2>
</div>

<div class="stat-icon bg-success-subtle text-success">
<i class="bi bi-check-circle"></i>
</div>

</div>

</div>
</div>

</div>


<!-- TABLE -->
<div class="card-glass p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h6 class="fw-bold mb-0">
Pengaduan Terbaru
</h6>

<a href="{{ route('siswa.pengaduan.index') }}"
class="btn btn-sm btn-outline-dark rounded-pill px-3">
Lihat Semua
</a>

</div>


<div class="table-responsive">

<table class="table table-modern align-middle">

<thead class="text-center">
<tr>
<th>Kategori</th>
<th>Deskripsi</th>
<th>Tanggal</th>
<th>Status</th>
<th width="15%">Aksi</th>
</tr>
</thead>

<tbody class="text-center">

@forelse($recent as $p)

<tr>

<td>
<span class="badge bg-light text-dark border">
{{ $p->kategori_label }}
</span>
</td>

<td style="max-width:250px;">
{{ \Illuminate\Support\Str::limit($p->deskripsi,80) }}
</td>

<td>
<small class="text-muted">
{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
</small>
</td>

<td>

@if($p->status == 'selesai')

<span class="badge-soft-success">
Selesai
</span>

@elseif($p->status == 'diproses')

<span class="badge-soft-warning">
Diproses
</span>

@else

<span class="badge-soft-secondary">
Menunggu
</span>

@endif

</td>

<td>

<div class="d-flex gap-2">
<a href="{{ route('siswa.pengaduan.show',$p->id) }}"
class="btn btn-sm btn-dark rounded-pill px-3">
<i class="bi bi-eye"></i>
</a>

<a href="{{ route('siswa.pengaduan.edit',$p->id) }}"
class="btn btn-sm btn-outline-primary rounded-pill px-3">
<i class="bi bi-pencil"></i>
</a>

<form action="{{ route('siswa.pengaduan.destroy',$p->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus?')">
<i class="bi bi-trash"></i>
</button>
</form>
</div>

</td>

</tr>

@empty

<tr>
<td colspan="5" class="text-muted py-4">
Belum ada pengaduan
</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

@endsection
