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

        .auth-container {
            width: 100%;
            max-width: 860px; /* DIPERKECIL */
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            display: flex;
        }

        /* KIRI */
        .auth-left {
            flex: 1;
            background: linear-gradient(
                rgba(15, 61, 46, 0.92),
                rgba(15, 61, 46, 0.92)
            ),
            url('https://images.unsplash.com/photo-1509042239860-f550ce710b93');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 45px; /* DIPERKECIL */
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-left h1 {
            font-size: 30px; /* DIPERKECIL */
            font-weight: 600;
            margin-bottom: 8px; /* SEJAJAR */
            line-height: 1.2;
        }

        .auth-left p {
            font-size: 14px;
            line-height: 1.6;
            opacity: 0.9;
            margin: 0;
        }

        /* KANAN */
        .auth-right {
            flex: 1;
            padding: 45px 40px; /* DIPERKECIL */
        }

        .auth-right h2 {
            color: #0f3d2e;
            font-size: 24px; /* DIPERKECIL */
            margin-bottom: 25px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px; /* DIPERKECIL */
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
            margin-top: 5px;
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

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
                max-width: 420px;
            }

            .auth-left {
                padding: 35px;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="auth-container">

    <!-- KIRI -->
    <div class="auth-left">
        <h1>☕ Selamat Datang</h1>
        <p>Nikmati harimu dengan secangkir kopi yang nikmat</p>
    </div>

    <!-- KANAN -->
    <div class="auth-right">
        <h2>Login Akun</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

        <div class="register-text">
            <span>Belum punya akun?</span>
            <a href="{{ route('register') }}">Buat Akun</a>
        </div>
    </div>

</div>

</body>
</html>
