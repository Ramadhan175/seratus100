<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pol Lapor | Sistem Pelaporan Sarana Sekolah</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .hero {
    min-height: 100vh;
    background:
        linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
        url('{{ asset("img/bg.jpg") }}');
    background-size: cover;
    background-position: center;
}


        .btn-custom {
            background-color: #1da1f2;
            border: none;
            border-radius: 15px;
            padding: 10px 26px;
            font-weight: 500;


        }

        .btn-custom:hover {
            background-color: #0d8ddb;
        }

    .fitur-section {
        background: linear-gradient(135deg, #f8fafc, #eef2ff);
        padding: 80px 0;
    }

    .fitur-title h3 {
        font-weight: 700;
        font-size: 32px;
    }

    .fitur-title p {
        color: #6c757d;
        max-width: 600px;
        margin: auto;
    }

    .fitur-card {
        border: none;
        border-radius: 20px;
        padding: 30px;
        transition: all 0.3s ease;
        background: #ffffff;
    }

    .fitur-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }

    .fitur-icon {
        font-size: 40px;
        color: #4f46e5;
        margin-bottom: 20px;
    }

    .fitur-card h5 {
        font-weight: 600;
        margin-bottom: 15px;
    }

    .fitur-card p {
        color: #6c757d;
        font-size: 14px;
    }
    .footer {
        background: #0f172a;
        color: #cbd5e1;
        padding: 60px 0 20px;
    }

    .footer h5 {
        color: #ffffff;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .footer a {
        color: #cbd5e1;
        text-decoration: none;
        transition: 0.3s;
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .footer a:hover {
        color: #6366f1;
        padding-left: 5px;
    }

    .footer .social-icons a {
        display: inline-block;
        margin-right: 10px;
        font-size: 18px;
        color: #cbd5e1;
        transition: 0.3s;
    }

    .footer .social-icons a:hover {
        color: #6366f1;
        transform: translateY(-3px);
    }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        margin-top: 40px;
        padding-top: 20px;
        font-size: 14px;
        text-align: center;
        color: #94a3b8;
    }



    </style>
</head>
<body>

<section class="hero text-white d-flex flex-column">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark px-5 pt-4 ">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <img src="{{ asset('img/bgg.png') }}" width="120px">

        </a>

        <div class="ms-auto">
            <a href="/siswa/login" class="btn btn-custom text-white me-2">Login</a>
        </div>
    </nav>

    <!-- HERO CONTENT -->
    <div class="container h-100 flex-grow-1 d-flex align-items-center">
    <div class="row w-100">
        <div class="col-lg-6">
            <h1 class="fw-bold display-5">
                Sistem <span class="text-info">Pelaporan</span><br>
                untuk Sarana Sekolah
            </h1>

            <p class="mt-4 opacity-75 fs-6">
                Setiap pengaduan tercatat secara rapi, diproses secara transparan, dan ditindaklanjuti dengan cepat oleh pihak terkait demi menciptakan lingkungan yang nyaman dan aman.
            </p>

            <div class="mt-4 d-flex gap-3">
                <a href="/siswa/login" class="btn btn-custom text-white">
                    Ajukan Pengaduan
                </a>
                <a href="#" class="text-white text-decoration-none align-self-center">
                    Pelajari Selengkapnya
                </a>
            </div>
        </div>
    </div>
</div>


</section>
<section class="fitur-section">
    <div class="container">
        <div class="text-center mb-5 fitur-title">
            <h3>Fitur Unggulan Kami</h3>
            <p>
                Kami menghadirkan fitur modern yang mempermudah pengguna dalam melaporkan
                dan memantau kondisi sarana sekolah secara cepat dan transparan.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="fitur-card text-center shadow-sm h-100">
                    <div class="fitur-icon">
                        <i class="bi bi-megaphone"></i>
                    </div>
                    <h5>Pelaporan Mudah</h5>
                    <p>
                        Laporkan kerusakan sarana dan prasarana hanya dalam beberapa langkah,
                        kapan saja dan di mana saja dengan sistem yang responsif.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="fitur-card text-center shadow-sm h-100">
                    <div class="fitur-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h5>Monitoring Real-Time</h5>
                    <p>
                        Pantau perkembangan pengaduan secara transparan mulai dari
                        diajukan, diproses, hingga selesai secara langsung.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="fitur-card text-center shadow-sm h-100">
                    <div class="fitur-icon">
                        <i class="bi bi-gear"></i>
                    </div>
                    <h5>Pengelolaan Terpusat</h5>
                    <p>
                        Semua laporan dikelola dalam satu sistem terintegrasi oleh admin
                        untuk memastikan penanganan cepat dan terorganisir.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer">
    <div class="container">
        <div class="row">

            <!-- Brand -->
            <div class="col-md-4 mb-4">
                <h5>PolLapor</h5>
                <p style="font-size:14px;">
                    Sistem pelaporan sarana dan prasarana sekolah yang modern,
                    transparan, dan mudah digunakan oleh seluruh warga sekolah.
                </p>
                <div class="social-icons mt-3">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Menu -->
            <div class="col-md-2 mb-4">
                <h5>Menu</h5>
                <a href="#">Beranda</a>
                <a href="#">Fitur</a>
                <a href="#">Tentang</a>
                <a href="#">Kontak</a>
            </div>

            <!-- Layanan -->
            <div class="col-md-3 mb-4">
                <h5>Layanan</h5>
                <a href="#">Pelaporan Online</a>
                <a href="#">Monitoring</a>
                <a href="#">Manajemen Admin</a>
                <a href="#">Riwayat Laporan</a>
            </div>

            <!-- Kontak -->
            <div class="col-md-3 mb-4">
                <h5>Kontak</h5>
                <a href="#"><i class="bi bi-geo-alt"></i> Indonesia</a>
                <a href="#"><i class="bi bi-envelope"></i> info@pollapor.com</a>
                <a href="#"><i class="bi bi-telephone"></i> +62 812 3456 7890</a>
            </div>

        </div>

        <div class="footer-bottom">
            &copy; 2026 PolLapor. All rights reserved.
        </div>
    </div>
</footer>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
