<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 25px 40px rgba(0,0,0,0.2);
            padding: 40px;
            background: white;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-admin {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            background: #4e73df;
            border: none;
        }

        .btn-admin:hover {
            background: #2e59d9;
        }

        .logo-circle {
            width: 70px;
            height: 70px;
            background: #4e73df;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 28px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="logo-circle">
        <i class="bi bi-shield-lock-fill"></i>
    </div>

    <h4 class="text-center fw-bold mb-4">Login Admin</h4>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/admin/login">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="masukan username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="masukan password" required>
        </div>

        <button class="btn btn-admin w-100">
            <i class="bi bi-box-arrow-in-right"></i> Login Admin
        </button>
    </form>

    <div class="text-center mt-4">
        <small>Bukan admin? <a href="/siswa/login">Login Siswa</a></small>
    </div>

</div>

</body>
</html>
