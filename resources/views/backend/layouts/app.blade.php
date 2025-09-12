<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - E-Commerce Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brand:#000; --brand-600:#111; --neutral-50:#fafafa; --neutral-100:#f6f7f9; --neutral-150:#f0f1f3; --neutral-200:#e9ecef; --neutral-400:#adb5bd; }
        body { background:var(--neutral-50); }
        .layout { display:grid; grid-template-columns: 260px 1fr; min-height:100vh; }
        .sidebar { border-right:1px solid var(--neutral-200); background:#fff; position:sticky; top:0; height:100vh; padding:1rem; }
        .sidebar .brand { font-weight:700; letter-spacing:.3px; margin-bottom:1rem; }
        .sidebar .nav-link { color:#111; border-radius:10px; padding:.6rem .75rem; display:flex; align-items:center; gap:.6rem; }
        .sidebar .nav-link:hover { background: var(--neutral-100); }
        .sidebar .nav-link.active { background:#111; color:#fff; }
        .topbar { position:sticky; top:0; z-index:10; background:linear-gradient(180deg,#ffffff, var(--neutral-100)); border-bottom:1px solid var(--neutral-200); }
        .content { padding:1.25rem; background: linear-gradient(180deg, var(--neutral-100), var(--neutral-50)); }
        .btn-theme { background:var(--brand); color:#fff; border:none; }
        .btn-theme:hover { background:var(--brand-600); color:#fff; }
        .btn-outline-theme { border:1px solid var(--brand); color:var(--brand); background:#fff; }
        .btn-outline-theme:hover { background:var(--brand); color:#fff; }
        .card-modern { border:1px solid var(--neutral-200); border-radius:14px; background:#fff; }
        .card-muted { border:1px solid var(--neutral-200); border-radius:14px; background:var(--neutral-100); }
        .section-heading { color:#111; font-weight:600; }
        .section-sub { color:var(--neutral-400); font-size:.9rem; }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">Admin</div>
            <nav>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backend.dashboard') ? 'active' : '' }}" href="{{ route('backend.dashboard') }}"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backend.categories.*') ? 'active' : '' }}" href="{{ route('backend.categories.index') }}"><i class="fa-solid fa-tags"></i><span>Categories</span></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backend.products.*') ? 'active' : '' }}" href="{{ route('backend.products.index') }}"><i class="fa-solid fa-box"></i><span>Products</span></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backend.orders.*') ? 'active' : '' }}" href="{{ route('backend.orders.index') }}"><i class="fa-solid fa-bag-shopping"></i><span>Orders</span></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backend.customers.*') ? 'active' : '' }}" href="{{ route('backend.customers.index') }}"><i class="fa-solid fa-user"></i><span>Customers</span></a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('backend.reports.*') ? 'active' : '' }}" href="{{ route('backend.reports.index') }}"><i class="fa-solid fa-chart-pie"></i><span>Reports</span></a></li>
                </ul>
            </nav>
        </aside>
        <div>
            <div class="topbar">
                <div class="container-fluid d-flex justify-content-between align-items-center py-2">
                    <h1 class="h5 m-0">@yield('page-title', 'Dashboard')</h1>
                    <div class="dropdown">
                        <a class="btn btn-outline-theme dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="px-3 py-1">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="content container-fluid">
                @if(session('success'))
                    <div class="alert alert-success border-0" style="background:#f6f7f9; color:#111;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger border-0" style="background:#f6f7f9; color:#111;">{{ session('error') }}</div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
