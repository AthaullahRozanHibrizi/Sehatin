<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sehatin</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f9f9f9;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #0d6efd;
        }
    </style>

    <style>
    body.dark {
        background: #0f0f0f;
        color: #eaeaea;
    }

    .navbar,
    .card,
    .table,
    .dropdown-menu {
        transition: 0.3s;
    }

    /* Brand adjustments */
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }

    .card {
        border-radius: 12px;
    }

    .container.my-4 {
        max-width: 1100px;
    }

    body.dark .navbar {
        background: #1a1a1a !important;
    }

    body.dark .card {
        background: #1c1c1c;
        color: white;
    }

    body.dark .table {
        color: white;
    }

    body.dark .hero-section {
        background: #212121;
    }
    </style>


</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">Sehatin</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
        <button id="darkToggle" class="btn btn-sm btn-outline-secondary ms-2">
            🌙
         </button>
            </li>


                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('doctors.list') }}">Dokter</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('appointments.my') }}">Janji Temu Saya</a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-link nav-link">Logout</button>
                        </form>
                    </li>


                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- IMPORTANT FOR MIDTRANS -->
@yield('scripts')

<script>
    // Ambil mode dari localStorage
    const currentTheme = localStorage.getItem("theme");

    if (currentTheme === "dark") {
        document.body.classList.add("dark-mode");
    }

    document.getElementById("darkModeToggle").onclick = function() {
        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {
            localStorage.setItem("theme", "dark");
        } else {
            localStorage.setItem("theme", "light");
        }
    };
</script>
<footer class="mt-5 bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row">

            <!-- Logo & Deskripsi -->
            <div class="col-md-4 mb-3">
                <h3 class="fw-bold">Sehatin</h3>
                <p>Aplikasi layanan kesehatan digital yang membantu Anda menemukan dokter, membuat janji temu, dan mengelola kesehatan secara efisien.</p>
            </div>

            <!-- Menu -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold mb-3">Navigasi</h5>
                <ul class="list-unstyled">
                    <li><a href="/" class="text-white-50">Beranda</a></li>
                    <li><a href="/browse-doctors" class="text-white-50">Dokter</a></li>
                    <li><a href="/my-appointments" class="text-white-50">Janji Temu Saya</a></li>
                    <li><a href="/about" class="text-white-50">Tentang Kami</a></li>
                    <li><a href="/contact" class="text-white-50">Kontak</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold mb-3">Hubungi Kami</h5>
                <p class="text-white-50 mb-1">Email: support@sehatin.com</p>
                <p class="text-white-50 mb-1">WhatsApp: 0812-3456-7890</p>

                <div class="mt-3">
                    <a href="#" class="text-white me-3 fs-3"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white me-3 fs-3"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-3"><i class="bi bi-twitter"></i></a>
                </div>
            </div>

        </div>

        <hr class="border-secondary mt-4">

        <p class="text-center text-white-50">© 2025 Sehatin. All rights reserved.</p>
    </div>
</footer>

<script>
    const toggle = document.getElementById('darkToggle');
    const body = document.body;

    // Load saved mode saat buka web
    if(localStorage.getItem('dark') === 'true'){
        body.classList.add('dark');
    }

    toggle.addEventListener('click', () => {
        body.classList.toggle('dark');
        localStorage.setItem('dark', body.classList.contains('dark'));
    });
</script>


</body>
</html>
