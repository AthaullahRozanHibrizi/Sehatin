<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sehatin</title>

    <!-- Icons & Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --primary: #0b76ff;
            --muted: #6c757d;
            --card-radius: 12px;
        }

        html,body{font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;}

        body {
            background: #f6f8fb;
            color: #212529;
        }

        .navbar-brand {font-weight:700; font-size:1.15rem; color:var(--primary)}

        .navbar {background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.9));}
        .navbar .nav-link{color:#4b5563}

        .btn-cta {background: var(--primary); border-color: var(--primary); color: #fff}
        .btn-cta:hover {background:#0964d9}

        .card {border-radius: var(--card-radius);}
        .feature-card {border:0}

        .hero-section {
            background: linear-gradient(90deg, rgba(11,118,255,0.12), rgba(11,118,255,0.04));
            padding: 3.5rem 0;
            border-radius: 18px;
        }

        .hero-img {max-height:320px}

        .doctor-card img {border:6px solid #fff}

        footer{background:#0f1724;color:#cbd5e1}
        footer a{color:#cbd5e1}

        /* Dark mode */
        body.dark {
            background: #071028;
            color: #e6eef8;
        }
        body.dark .navbar {background: rgba(8,10,20,0.6) !important}
        body.dark footer{background:#050812}

        .container.my-4{max-width:1100px}
    </style>

    @stack('head')
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="/images/logo.png" alt="Sehatin" style="height:34px;margin-right:10px;object-fit:contain">Sehatin
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2 d-none d-md-block">
                    <form action="{{ route('doctors.list') }}" class="d-flex">
                        <input class="form-control form-control-sm rounded-pill me-2" type="search" placeholder="Cari dokter atau spesialis" aria-label="Search">
                        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </li>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('doctors.list') }}">Dokter</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('appointments.my') }}">Janji Saya</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-link nav-link">Logout</button></form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-sm btn-cta ms-2" href="{{ route('register') }}">Daftar</a></li>
                @endauth

                <li class="nav-item ms-3">
                    <button id="darkToggle" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4">
    @yield('content')
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

<script>
    (function(){
        const body = document.body;
        const toggle = document.getElementById('darkToggle');
        const theme = localStorage.getItem('theme');

        if(theme === 'dark') body.classList.add('dark');

        toggle.addEventListener('click', function(){
            body.classList.toggle('dark');
            localStorage.setItem('theme', body.classList.contains('dark') ? 'dark' : 'light');
        });
    })();
</script>

<x-footer />

</body>
</html>
