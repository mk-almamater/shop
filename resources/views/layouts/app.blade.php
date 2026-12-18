<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Servis') – KROF IT</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%231b2133'/><rect x='8' y='8' width='16' height='16' rx='2' fill='none' stroke='%237dd3fc' stroke-width='2.5'/><path d='M12 4v4M16 4v4M20 4v4M12 24v4M16 24v4M20 24v4' stroke='%238aa0be' stroke-width='2'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* barve po vizitki KROF IT */
        :root {
            --krof-dark: #1b2133;
            --krof-dark-2: #252d44;
            --krof-blue: #4fa9dc;
            --krof-blue-dark: #2f86ba;
            --krof-glow: #7dd3fc;
            --krof-steel: #8aa0be;
        }
        body {
            background: #eef2f7;
        }
        h1, h2, .h3, .h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--krof-dark);
        }

        /* stranska vrstica z rahlim vzorcem tiskanega vezja */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: var(--krof-dark);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' fill='none' stroke='%238aa0be' stroke-width='2' opacity='0.12'%3E%3Cpath d='M10 0v30h30v40M80 0v20l20 20h20M0 90h40l20 20v10M90 120V80h30'/%3E%3Ccircle cx='40' cy='74' r='4'/%3E%3Ccircle cx='60' cy='112' r='4'/%3E%3Ccircle cx='90' cy='76' r='4'/%3E%3C/svg%3E");
        }
        .sidebar .nav-link {
            color: #cfd6e2;
            border-radius: 0.5rem;
            padding: 0.6rem 0.9rem;
        }
        .sidebar .nav-link:hover {
            background: var(--krof-dark-2);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: var(--krof-dark-2);
            color: var(--krof-glow);
            box-shadow: inset 3px 0 0 var(--krof-glow), 0 0 12px rgba(125, 211, 252, 0.15);
        }

        /* logotip */
        .logo {
            text-decoration: none;
            font-family: 'Montserrat', sans-serif;
        }
        .logo-chip {
            width: 2.6rem;
            height: 2.6rem;
            border: 2px solid var(--krof-glow);
            border-radius: 0.4rem;
            color: var(--krof-glow);
            font-size: 1.3rem;
            box-shadow: 0 0 14px rgba(125, 211, 252, 0.45);
        }
        .logo-name {
            color: #e5e7eb;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: 0.06em;
            line-height: 1;
        }
        .logo-tagline {
            color: var(--krof-blue);
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* gumbi v barvi znamke */
        .btn-brand {
            --bs-btn-color: #fff;
            --bs-btn-bg: var(--krof-blue);
            --bs-btn-border-color: var(--krof-blue);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: var(--krof-blue-dark);
            --bs-btn-hover-border-color: var(--krof-blue-dark);
            --bs-btn-active-bg: var(--krof-blue-dark);
            --bs-btn-active-border-color: var(--krof-blue-dark);
        }
        .btn-outline-brand {
            --bs-btn-color: var(--krof-blue-dark);
            --bs-btn-border-color: var(--krof-blue);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: var(--krof-blue);
            --bs-btn-hover-border-color: var(--krof-blue);
            --bs-btn-active-bg: var(--krof-blue-dark);
        }
        .text-brand {
            color: var(--krof-blue) !important;
        }
        main .nav-pills .nav-link {
            color: var(--krof-dark);
        }
        main .nav-pills .nav-link.active {
            background: var(--krof-dark);
            color: #fff;
        }
        .card {
            border-color: #dbe2ec;
        }
        a {
            color: var(--krof-blue-dark);
        }
        .stat-icon {
            width: 3rem;
            height: 3rem;
            font-size: 1.4rem;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column flex-shrink-0">
        <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center gap-2 mb-4 px-1">
            <span class="logo-chip d-flex align-items-center justify-content-center"><i class="bi bi-cpu"></i></span>
            <span>
                <span class="logo-name d-block">KROF IT</span>
                <span class="logo-tagline">Računalniške storitve</span>
            </span>
        </a>

        <nav class="nav nav-pills flex-column gap-1">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Pregled
            </a>
            <a href="{{ route('computers.index') }}"
               class="nav-link {{ request()->routeIs('computers.*') ? 'active' : '' }}">
                <i class="bi bi-laptop me-2"></i> Računalniki
            </a>
            <a href="{{ route('customers.index') }}"
               class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Stranke
            </a>
        </nav>

        <div class="mt-auto px-2 small" style="color: var(--krof-steel)">
            Matej Krof s.p.
        </div>
    </aside>

    <main class="flex-grow-1 p-4">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
