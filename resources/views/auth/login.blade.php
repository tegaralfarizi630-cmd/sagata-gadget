<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SAGATA GADGET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #101827, #243b55);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 15px 40px rgba(0,0,0,.25);
        }

        .brand {
            color: #1769aa;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .btn-login {
            background: #1769aa;
            color: white;
            width: 100%;
            padding: 12px;
        }

        .btn-login:hover {
            background: #104d80;
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="brand">SAGATA GADGET</h2>
        <p class="text-muted">Administrator Login</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning">
            {{ session('error') }}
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
            <label class="form-label">Email Administrator</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password"
                   required>
        </div>

        <button type="submit" class="btn btn-login">
            Login
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        &copy; 2026 SAGATA GADGET
    </p>

</div>

</body>
</html>
