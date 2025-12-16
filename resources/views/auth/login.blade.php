<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Coffee Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #0f3d2e, #1b5e43);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            border-radius: 14px;
            padding: 35px 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        .login-card h2 {
            text-align: center;
            color: #0f3d2e;
            font-size: 22px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .login-card p {
            text-align: center;
            font-size: 13px;
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 14px;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 12px 40px 12px 12px;
            border-radius: 7px;
            border: 1px solid #ddd;
            font-size: 13px;
            transition: 0.25s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0f3d2e;
            box-shadow: 0 0 0 2px rgba(15,61,46,0.12);
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 12px;
            color: #0f3d2e;
            user-select: none;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .options label {
            color: #555;
            cursor: pointer;
        }

        .options a {
            color: #0f3d2e;
            text-decoration: none;
            font-weight: 500;
        }

        .options a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #0f3d2e;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #145a32;
        }

        .register-text {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
        }

        .register-text span {
            color: #666;
        }

        .register-text a {
            color: #0f3d2e;
            font-weight: 600;
            text-decoration: none;
            margin-left: 4px;
        }

        .register-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">

    <h2>☕ Login</h2>
    <p>Masuk dan nikmati kopi favoritmu</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <input
                type="email"
                name="email"
                placeholder="Email"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Password"
                required
            >
            <span class="toggle-password" onclick="togglePassword()">Lihat</span>
        </div>

       

        <button type="submit" class="btn-login">
            Masuk
        </button>
    </form>

    <div class="register-text">
        <span>Belum punya akun?</span>
        <a href="{{ route('register') }}">Daftar</a>
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        password.type = password.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
