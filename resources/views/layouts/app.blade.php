<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JedaStudio Inventario')</title>
    <link rel="icon" href="{{ asset($empresa?->favicon ?: 'favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1f2937;
            --paper: #f9fafb;
            --accent: #0f766e;
            --accent-2: #f97316;
            --danger: #b91c1c;
            --line: #d1d5db;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 10% 10%, rgba(15, 118, 110, 0.12), transparent 40%),
                radial-gradient(circle at 90% 0%, rgba(249, 115, 22, 0.15), transparent 35%),
                var(--paper);
        }

        .container {
            width: min(1100px, 94%);
            margin: 0 auto;
            padding: 1.2rem 0 2.4rem;
        }

        .topbar {
            position: sticky;
            top: 0;
            backdrop-filter: blur(8px);
            background: rgba(249, 250, 251, 0.9);
            border-bottom: 1px solid var(--line);
            z-index: 10;
        }

        .topbar-inner {
            width: min(1100px, 94%);
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 0;
            position: relative;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .brand small {
            color: var(--accent);
            font-weight: 700;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 10px;
            background: #fff;
            border: 1px solid var(--line);
            padding: 0.25rem;
        }

        .nav {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .nav-toggle {
            display: none;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
            cursor: pointer;
            padding: 0.45rem 0.65rem;
            font: inherit;
            font-weight: 700;
        }

        .nav-toggle-line {
            display: block;
            width: 18px;
            height: 2px;
            background: currentColor;
            margin: 3px 0;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .nav a {
            text-decoration: none;
            color: var(--ink);
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .nav a:hover {
            border-color: var(--line);
            background: #fff;
        }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: 0 12px 24px rgba(31, 41, 55, 0.06);
        }

        .grid {
            display: grid;
            gap: 1rem;
        }

        .grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        h1 { margin: 0 0 0.5rem; font-size: clamp(1.5rem, 3vw, 2rem); }
        h2 { margin: 0 0 0.8rem; font-size: 1.15rem; }

        .actions {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin: 0.8rem 0 0;
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 0.55rem 0.9rem;
            text-decoration: none;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary { background: var(--accent); color: #fff; }
        .btn-secondary { background: #111827; color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }

        .muted { color: #6b7280; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: #fff;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6), 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 0.8rem;
            flex-wrap: wrap;
            margin-bottom: 0.9rem;
        }

        .filter-form {
            width: 100%;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2.4fr 1fr 1fr auto auto;
            gap: 0.6rem;
            align-items: end;
        }

        .filter-grid.single {
            grid-template-columns: 1fr auto auto;
        }

        .filter-group label {
            margin-bottom: 0.2rem;
        }

        .table-title-meta {
            color: #6b7280;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.2rem 0.1rem;
        }

        .table-wrap table {
            border-radius: 0;
            border: none;
            min-width: 680px;
        }

        .table-wrap tbody tr:nth-child(even) {
            background: #fcfcfd;
        }

        .table-wrap tbody tr:hover {
            background: #f0fdfa;
        }

        th, td {
            border-bottom: 1px solid var(--line);
            text-align: left;
            padding: 0.65rem;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            font-weight: 700;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.8rem;
        }

        label {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.88rem;
            font-weight: 700;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.55rem 0.6rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
            background: #fff;
        }

        .error { color: var(--danger); margin-top: 0.2rem; font-size: 0.83rem; }
        .tag { font-size: 0.78rem; padding: 0.25rem 0.45rem; border-radius: 999px; background: #e5e7eb; display: inline-block; }
        .tag.credit { background: #fef3c7; color: #92400e; }
        .tag.payment { background: #dcfce7; color: #166534; }

        .pagination-wrap {
            margin-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.7rem;
            flex-wrap: wrap;
            border-top: 1px solid var(--line);
            padding-top: 0.8rem;
        }

        .pagination-meta {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .pagination-btn {
            text-decoration: none;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            border-radius: 8px;
            padding: 0.35rem 0.65rem;
            font-size: 0.86rem;
            font-weight: 700;
        }

        .pagination-btn.is-disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .pagination-page {
            font-size: 0.85rem;
            color: #4b5563;
            font-weight: 700;
            padding: 0 0.2rem;
        }

        @media (max-width: 900px) {
            .grid-4, .grid-3, .grid-2, .form-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                position: sticky;
            }

            .topbar-inner {
                align-items: center;
                justify-content: space-between;
            }

            .nav-toggle {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }

            .nav {
                position: absolute;
                left: 0;
                right: 0;
                top: calc(100% + 0.55rem);
                display: none;
                flex-direction: column;
                background: #ffffff;
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 0.7rem;
                box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
            }

            .nav.is-open {
                display: flex;
            }

            .nav a,
            .nav form,
            .nav form .btn,
            .nav .tag {
                width: 100%;
            }

            .pagination-wrap {
                border-top: none;
                padding-top: 0.25rem;
            }

            .filter-grid,
            .filter-grid.single {
                grid-template-columns: 1fr;
            }

            .pagination-meta {
                width: 100%;
                font-size: 0.8rem;
            }

            .pagination-controls {
                width: 100%;
                justify-content: space-between;
            }

            .actions {
                width: 100%;
            }

            .actions .btn,
            .actions form {
                width: 100%;
            }

            .actions form .btn {
                width: 100%;
            }

            .table-wrap.table-responsive {
                border: none;
                overflow: visible;
                background: transparent;
            }

            .table-wrap.table-responsive table {
                min-width: 0;
            }

            .table-wrap.table-responsive thead {
                display: none;
            }

            .table-wrap.table-responsive tbody tr {
                display: block;
                margin-bottom: 0.9rem;
                border: 1px solid var(--line);
                border-radius: 12px;
                background: #fff;
                overflow: hidden;
            }

            .table-wrap.table-responsive tbody td {
                display: grid;
                grid-template-columns: 40% 1fr;
                gap: 0.6rem;
                align-items: start;
                border-bottom: 1px solid #e5e7eb;
            }

            .table-wrap.table-responsive tbody td:last-child {
                border-bottom: none;
            }

            .table-wrap.table-responsive tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #4b5563;
            }
        }
    </style>
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            @if ($empresa?->logo)
                <img class="brand-logo" src="{{ asset($empresa->logo) }}" alt="Logo empresa">
            @endif
            <div>
                <div>{{ $empresa?->razon_social ?: 'JedaStudio' }}</div>
                <small>{{ $empresa?->nit ? 'NIT ' . $empresa->nit : 'Inventario' }}</small>
            </div>
        </div>
        <button type="button" class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mainNav" aria-label="Abrir menu">
            <span class="nav-toggle-line"></span>
            <span class="nav-toggle-line"></span>
            <span class="nav-toggle-line"></span>
        </button>
        <nav class="nav" id="mainNav">
            @auth
                <a href="{{ route('web.dashboard') }}">Panel</a>
                <a href="{{ route('web.clients.index') }}">Clientes</a>
                <a href="{{ route('web.products.index') }}">Inventario</a>
                <a href="{{ route('web.shipments.index') }}">Envios y Tickets</a>
                <a href="{{ route('web.invoices.index') }}">Facturacion</a>
                <a href="{{ route('web.egresos.index') }}">Egresos</a>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('web.company.edit') }}">Empresa</a>
                    <a href="{{ route('web.users.index') }}">Usuarios</a>
                @endif
                <span class="tag">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="padding:0.35rem 0.7rem;">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sesion</a>
            @endauth
        </nav>
    </div>
</header>
<main class="container">
    @include('partials.alerts')
    @yield('content')
</main>
<script>
    (() => {
        const button = document.getElementById('navToggle');
        const nav = document.getElementById('mainNav');

        if (!button || !nav) {
            return;
        }

        const closeNav = () => {
            nav.classList.remove('is-open');
            button.setAttribute('aria-expanded', 'false');
        };

        button.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeNav);
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) {
                closeNav();
            }
        });
    })();
</script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
