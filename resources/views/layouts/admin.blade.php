<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CofiArbok — Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        body {
            background: #063b3b;
            font-family: 'Poppins', sans-serif;
        }
        .navbar-admin {
            background: #054545;
            padding: 15px 25px;
        }
        .nav-link-admin {
            color: #d7fff7;
            margin-right: 25px;
            font-weight: 500;
            transition: .2s;
            border-radius: 8px;
            padding: 6px 12px;
        }
        .nav-link-admin:hover {
            background: #0a6f6f;
            color: white;
        }
        .hamburger {
            cursor: pointer;
            width: 28px;
        }
        .hamburger div {
            height: 3px;
            background: white;
            margin: 5px 0;
            border-radius: 5px;
        }
        .dropdown-admin {
            background: #054545;
            border-radius: 10px;
        }
    </style>
</head>



<body>

    <!-- NAVBAR ADMIN -->
    <nav class="navbar-admin text-white flex justify-between items-center shadow-md">

        <!-- LEFT: Logo -->
        <h2 class="text-xl font-semibold tracking-wide">CofiArbok Admin</h2>

        <!-- CENTER: NAVIGATION -->
        <div class="flex items-center space-x-4">
            <a href="/admin/dashboard" class="nav-link-admin"> Dashboard</a>
            <a href="/admin/products" class="nav-link-admin"> Produk</a>
              <a href="/admin/categories" class="nav-link-admin">Kategori</a>
              <a href="/admin/transactions" class="nav-link-admin"> Transaksi</a>
           
        </div>

        <!-- RIGHT: HAMBURGER (LOGOUT) -->
        <div class="relative">
            <div class="hamburger" id="btnAdminMenu">
                <div></div>
                <div></div>
                <div></div>
            </div>

            <!-- Dropdown Logout -->
            <div id="adminDropdown"
                class="hidden absolute right-0 mt-3 w-40 dropdown-admin shadow-lg py-2">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 hover:bg-red-600 hover:text-white rounded-lg transition">
                        🔐 Logout
                    </button>
                </form>

            </div>
        </div>

    </nav>


    <!-- ISI HALAMAN -->
    <main class="p-6 text-white">
        @yield('content')
    </main>


<script>
    // Toggle dropdown admin
    document.getElementById("btnAdminMenu").addEventListener("click", function () {
        const menu = document.getElementById("adminDropdown");
        menu.classList.toggle("hidden");
    });

    // Tutup jika klik di luar menu
    document.addEventListener("click", function (e) {
        const menu = document.getElementById("adminDropdown");
        const btn = document.getElementById("btnAdminMenu");

        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.add("hidden");
        }
    });
</script>

</body>
</html>
