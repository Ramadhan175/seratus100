<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }


        /* Sidebar */
        .sidebar {
            width: 300px;
    background: #ffffff;
    min-height: 100vh;
    padding: 24px 20px;
    border-right: 1px solid #e5e7eb;
    display: flex;
    flex-direction: column;
        }



        .logo-box img {
            width: 120px;
            height: 90px;
            object-fit: contain;
            border-radius: 12px;
            margin-left: 40px
        }

        .menu {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 14px;
    margin-bottom: 10px;
    color: #374151;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.25s ease;
    text-decoration: none; /* HILANGKAN UNDERLINE */
}

.menu i {
    font-size: 18px;
}

.menu:hover {
    background: #f3f4f6;
    color: #111827;
}

.menu.active {
    background: #2563eb;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
}

.menu.logout:hover {
    background: #fee2e2;
    color: #b91c1c !important;
}
.menu-wrapper {
    margin-top: 30px;
}
.admin-info {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
}
.admin-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #2563eb;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.sidebar-footer {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}
        /* Content */
        .content {
            padding: 32px;
            width: 100%;
        }

        .card-soft {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .stat-card {
            padding: 24px;
            border-radius: 18px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.08);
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

        <div class="menu-wrapper">
            <a href="/dashboard"
   class="menu {{ request()->is('dashboard') ? 'active' : '' }}">
    <i class="bi bi-speedometer2"></i>
    Dashboard
</a>


<a href="{{ route('admin.pengaduan.index') }}"
class="menu {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
<i class="bi bi-journal-text"></i>
Pengaduan
</a>
<a href="{{ route('admin.kategori.index') }}"
class="menu {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
<i class="bi bi-tags"></i>
Kategori
</a>
<a href="{{ route('admin.siswa.index') }}"
class="menu {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
    <i class="bi bi-people"></i>
    Akun Siswa
</a>
        </div>
    </div>

    <!-- FOOTER SIDEBAR -->
    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->guard('admin')->user()->username, 0, 1)) }}
            </div>
            <div>
                    <div class="fw-semibold">{{ auth()->guard('admin')->user()->username }}</div>
                <small class="text-muted">Administrator</small>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="w-100">
            @csrf
            <button type="submit" class="menu logout text-danger w-100 border-0 bg-transparent" style="text-align: left;">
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
