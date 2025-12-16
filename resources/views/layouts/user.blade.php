<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CofiArbok — User</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #022c22, #064e3b);
            font-family: 'Poppins', sans-serif;
        }

        /* NAVBAR USER */
        .navbar-user {
            background: linear-gradient(90deg, #043a2f, #065f46);
            padding: 14px 25px;
        }

        .nav-link-user {
            color: #d1fae5;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 10px;
            transition: .2s;
            text-decoration: none;
        }

        .nav-link-user:hover {
            background: #059669;
            color: white;
        }

        /* DROPDOWN */
        .dropdown-user {
            background: #043a2f;
            border-radius: 14px;
        }
    </style>
</head>

<body>

<!-- NAVBAR USER -->
<nav class="navbar-user flex justify-between items-center shadow-lg">

    <!-- LOGO -->
    <h2 class="text-xl text-white font-semibold tracking-wide">
        ☕ CofiArbok
    </h2>

    <!-- MENU -->
    <div class="flex items-center gap-3">
        <a href="{{ route('user.dashboard') }}" class="nav-link-user"> Menu</a>
        <a href="{{ route('user.cart') }}" class="nav-link-user"> Cart</a>
          <a href="{{ route('user.transactions.index') }}" class="nav-link-user"> riwayat</a>
    </div>

    <!-- HAMBURGER MENU -->
    <div class="relative">
        <button id="btnUserMenu"
            class="w-10 h-10 flex items-center justify-center
                   rounded-xl bg-emerald-600 hover:bg-emerald-700
                   text-white text-xl transition">
            ☰
        </button>

        <div id="userDropdown"
            class="hidden absolute right-0 mt-3 w-48 dropdown-user shadow-xl py-2">

            <div class="px-4 py-2 text-emerald-200 text-sm border-b border-emerald-700">
                👋 {{ Auth::user()->name }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full text-left px-4 py-2 text-red-300
                           hover:bg-red-600 hover:text-white transition rounded-lg">
                    🔐 Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<main class="p-6 text-white min-h-screen">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="text-center text-emerald-200 text-sm pb-4">
    © {{ date('Y') }} CofiArbok Coffee Shop
</footer>

<!-- JS -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const btn = document.getElementById('btnUserMenu');
    const dropdown = document.getElementById('userDropdown');

    btn.addEventListener('click', () => {
        dropdown.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    @if(session('success') && session('transaction_id'))
    Swal.fire({
        icon: 'success',
        title: 'Transaksi Berhasil 🎉',
        html: {!! json_encode(session('success')) !!},
        showCancelButton: true,
        confirmButtonText: '🖨️ Cetak Struk',
        cancelButtonText: 'Tutup',
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
    }).then((result) => {
        if (result.isConfirmed) {
            window.open(
                '{{ route('user.transactions.print', session('transaction_id')) }}',
                '_blank'
            );
        }
    });
    @elseif(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: {!! json_encode(session('success')) !!},
        confirmButtonColor: '#16a34a'
    });
    @endif

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: {!! json_encode(session('error')) !!},
        confirmButtonColor: '#dc2626'
    });
    @endif
});
</script>

</body>
</html>
