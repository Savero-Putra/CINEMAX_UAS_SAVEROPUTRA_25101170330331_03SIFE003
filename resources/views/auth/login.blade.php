<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | CINEMAX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101014;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: #1c1c24;
            color: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 18px;
            border: 1px solid #343440;
        }

        .brand {
            color: #e5b85c;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .form-control {
            background: #292934;
            border: 1px solid #41414d;
            color: white;
            padding: 12px;
        }

        .form-control:focus {
            background: #292934;
            color: white;
            border-color: #e5b85c;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .btn-login {
            background: #e5b85c;
            color: #171717;
            font-weight: bold;
            padding: 12px;
        }

        .btn-login:hover {
            background: #f0ca7b;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="brand">CINEMAX</div>
        <p class="text-secondary">MOVIE DATABASE ADMIN</p>
        <hr class="border-secondary">
        <h4>Welcome Back!</h4>
        <p class="text-secondary small">
            Silakan login untuk mengelola data film.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Masukkan username"
                value="{{ old('username') }}"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login w-100">
            LOGIN ADMIN
        </button>
    </form>

    <p class="text-center text-secondary small mt-4 mb-0">
        CINEMAX &copy; 2026
    </p>

</div>

</body>
</html>
