<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>PolLapor - Dashboard Siswa</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}
.logo-box img {
            width: 120px;
            height: 90px;
            object-fit: contain;
            border-radius: 12px;
            margin-left: 40px
        }

/* SIDEBAR */
.sidebar{
width:260px;
background:#ffffff;
min-height:100vh;
padding:24px 20px;
border-right:1px solid #e5e7eb;
display:flex;
flex-direction:column;
}

.logo-box{
font-size:20px;
font-weight:700;
margin-bottom:20px;
color:#4f46e5;
}

.menu{
display:flex;
align-items:center;
gap:12px;
padding:12px 16px;
border-radius:14px;
margin-bottom:10px;
color:#374151;
font-weight:500;
cursor:pointer;
transition:all .25s ease;
text-decoration:none;
}

.menu i{
font-size:18px;
}

.menu:hover{
background:#f3f4f6;
color:#111827;
}

.menu.active{
background:#4f46e5;
color:#ffffff !important;
box-shadow:0 4px 14px rgba(79,70,229,.35);
}

.menu.logout:hover{
background:#fee2e2;
color:#b91c1c !important;
}

/* CONTENT */
.content{
padding:32px;
width:100%;
}

/* USER INFO */
.user-info{
display:flex;
align-items:center;
gap:12px;
margin-bottom:12px;
}

.user-avatar{
width:42px;
height:42px;
border-radius:50%;
background:#4f46e5;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-weight:600;
}

.sidebar-footer{
margin-top:auto;
padding-top:20px;
border-top:1px solid #e5e7eb;
}

</style>
</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<aside class="sidebar">

<div>

<div class="logo-box">
            <img src="{{ asset('img/bgg.png') }}" alt="Logo">
        </div>

<!-- MENU -->
<a href="{{ route('dashboard.us') }}"
class="menu {{ request()->routeIs('dashboard.us') ? 'active' : '' }}">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="{{ route('siswa.pengaduan.index') }}"
class="menu {{ request()->routeIs('siswa.pengaduan.index') ? 'active' : '' }}">
<i class="bi bi-card-list"></i>
Pengaduan Saya
</a>

<a href="{{ route('siswa.pengaduan.create') }}"
class="menu {{ request()->routeIs('siswa.pengaduan.create') ? 'active' : '' }}">
<i class="bi bi-plus-circle"></i>
Buat Pengaduan
</a>

</div>


<!-- FOOTER SIDEBAR -->
<div class="sidebar-footer">

<div class="user-info">

<div class="user-avatar">
{{ strtoupper(substr(optional(auth()->guard('siswa')->user())->nama_lengkap ?? 'S',0,1)) }}
</div>

<div>
<div class="fw-semibold">
{{ optional(auth()->guard('siswa')->user())->nama_lengkap ?? 'Siswa' }}
</div>

<small class="text-muted">Siswa</small>
</div>

</div>

<form action="{{ route('logout') }}" method="POST">
@csrf
<button class="menu logout text-danger w-100 border-0 bg-transparent"
style="text-align:left;">
<i class="bi bi-box-arrow-right"></i>
Logout
</button>
</form>

</div>

</aside>

<!-- CONTENT -->
<main class="content">
@yield('content')
</main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
