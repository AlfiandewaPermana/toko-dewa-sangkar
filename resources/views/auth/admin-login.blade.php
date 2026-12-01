<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Administrator | Toko Dewa Sangkar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f1eb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.10);
        }

        .brand {
            color: #72502b;
            font-weight: 700;
        }

        .btn-login {
            background: #72502b;
            color: white;
        }

        .btn-login:hover {
            background: #56391d;
            color: white;
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-body p-4">

        <div class="text-center mb-4">
            <h3 class="brand">TOKO DEWA SANGKAR</h3>
            <p class="text-muted mb-0">Administrator Login</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Administrator</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    autofocus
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
                Login Administrator
            </button>
        </form>

        <p class="text-center text-muted small mt-4 mb-0">
            &copy; 2026 Toko Dewa Sangkar
        </p>

    </div>
</div>

</body>
</html>
