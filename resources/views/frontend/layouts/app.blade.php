<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Commerce Store')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        :root {
            --brand: #000000;
            --brand-600: #111111;
            --brand-50: #f5f5f5;
            --neutral-900: #111111;
            --neutral-700: #333333;
            --neutral-500: #6b6b6b;
            --neutral-300: #d4d4d4;
            --neutral-200: #e5e5e5;
            --neutral-100: #f5f5f5;
            --radius: 14px;
            --transition: 220ms cubic-bezier(.2,.6,.2,1);
        }

        html, body { font-family: 'Inter', 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"; color: var(--neutral-900); background: #fff; }
        /* Sticky footer layout */
        html, body { height: 100%; }
        body { min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1 0 auto; width: 100%; }

        a { text-decoration: none; }
        .link-muted { color: var(--neutral-700); }
        .link-muted:hover { color: var(--neutral-900); }

        .btn-brand { background: var(--brand); color: #fff; border: none; border-radius: 999px; padding: .6rem 1.1rem; box-shadow: 0 6px 18px rgba(0,0,0,.15); transition: transform var(--transition), box-shadow var(--transition), background var(--transition); }
        .btn-brand:hover { background: var(--brand-600); transform: translateY(-1px); box-shadow: 0 10px 24px rgba(0,0,0,.2); color:#fff; }
        .btn-outline-brand { border: 1px solid var(--brand); color: var(--brand); border-radius: 999px; padding: .55rem 1.05rem; transition: all var(--transition); }
        .btn-outline-brand:hover { background: var(--brand); color: #fff; }

        .rounded-lg { border-radius: var(--radius) !important; }
        .shadow-soft { box-shadow: 0 8px 24px rgba(15,17,21,.06); }
        .shadow-soft-lg { box-shadow: 0 16px 40px rgba(15,17,21,.08); }
        .card-modern { border: 1px solid var(--neutral-200); border-radius: var(--radius); overflow: hidden; transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition); }
        .card-modern:hover { transform: translateY(-3px); box-shadow: 0 16px 40px rgba(15,17,21,.08); border-color: var(--neutral-300); }
        .image-cover { object-fit: cover; width: 100%; height: 100%; }
        .muted { color: var(--neutral-500) !important; }
        .divider { border-top: 1px solid var(--neutral-200); }

        /* Sticky header */
        .site-header { position: sticky; top: 0; z-index: 1030; background: rgba(255,255,255,.9); backdrop-filter: saturate(160%) blur(8px); border-bottom: 1px solid rgba(17,17,17,.06); }
        .navbar-modern .nav-link { padding: .75rem 1rem; font-weight: 500; color: var(--neutral-700); }
        .navbar-modern .nav-link:hover, .navbar-modern .nav-link.active { color: var(--neutral-900); }
        .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .icon-btn { width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; border: 1px solid var(--neutral-200); background: #fff; color: var(--neutral-700); transition: all var(--transition); }
        .icon-btn:hover { color: var(--brand); border-color: var(--brand); transform: translateY(-1px); }

        /* Mega menu */
        .mega-dropdown .dropdown-menu { width: 100%; max-width: 980px; border-radius: 16px; border: 1px solid var(--neutral-200); margin-top: 1rem; padding: 1.25rem; box-shadow: 0 24px 60px rgba(15,17,21,.08); }
        .mega-col-title { font-weight: 600; margin-bottom: .5rem; }
        .mega-link { display: block; padding: .25rem 0; color: var(--neutral-700); }
        .mega-link:hover { color: var(--neutral-900); }

        /* Search */
        .search-wrap { position: relative; }
        .search-input { border-radius: 999px; padding-left: 2.5rem; padding-right: 2.5rem; }
        .search-icon { position: absolute; left: .75rem; top: 50%; transform: translateY(-50%); color: var(--neutral-500); }
        .search-clear { position: absolute; right: .5rem; top: 50%; transform: translateY(-50%); color: var(--neutral-500); }
        .search-suggest { position: absolute; top: calc(100% + .4rem); left: 0; right: 0; background: #fff; border: 1px solid var(--neutral-200); border-radius: 14px; box-shadow: 0 18px 48px rgba(15,17,21,.08); overflow: hidden; display: none; }
        .search-suggest.active { display: block; }
        .search-item { padding: .6rem .9rem; display: flex; align-items: center; gap: .6rem; }
        .search-item:hover { background: var(--neutral-100); }
        .search-thumb { width: 40px; height: 48px; background: var(--neutral-100); border-radius: 8px; }

        /* Offcanvas cart */
        .offcanvas-modern { border-left: 1px solid var(--neutral-200); }
        .cart-item { display: grid; grid-template-columns: 64px 1fr auto; gap: .9rem; align-items: center; padding: .75rem 0; border-bottom: 1px solid var(--neutral-200); }
        .cart-thumb { width: 64px; height: 80px; background: var(--neutral-100); border-radius: 10px; }

        /* Footer */
        .site-footer { background: #0f1111; color: #f8f9fa; }
        .site-footer a { color: #d1d5db; }
        .site-footer a:hover { color: #fff; }
        .footer-heading { color: #fff; font-weight: 600; margin-bottom: .75rem; }

        /* Utilities */
        .transition { transition: all var(--transition); }
        .hover-raise:hover { transform: translateY(-2px); }

        /* Force alerts to grayscale */
        .alert-success, .alert-danger { background: var(--neutral-100) !important; color: var(--neutral-900) !important; border: 1px solid var(--neutral-200) !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light site-header navbar-modern">
        <div class="container">
            <div class="d-flex align-items-center gap-2">
                <a class="navbar-brand" href="{{ route('frontend.home') }}">
                    <span class="text-dark">Samir</span>
                </a>
            </div>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Toggle navigation">
                <span class="fa-solid fa-bars"></span>
                    </button>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.home') ? 'active' : '' }}" href="{{ route('frontend.home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('frontend.shop.*') ? 'active' : '' }}" href="{{ route('frontend.shop.index') }}">Shop</a></li>
                </ul>
                <div class="d-none d-lg-flex align-items-center gap-2">
                    <div class="dropdown">
                    @auth
                        <button class="icon-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Account"><i class="fa-regular fa-user"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('frontend.orders.index') }}">Orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                <form action="{{ route('logout') }}" method="POST" class="px-3 py-1">
                                    @csrf
                                    <button class="btn btn-link p-0">Logout</button>
                                </form>
                                </li>
                            </ul>
                    @else
                        <a class="icon-btn" href="{{ route('login') }}" title="Login"><i class="fa-regular fa-user"></i></a>
                    @endauth
                    </div>
                    <button class="icon-btn position-relative" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer" title="Cart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Mobile slide-in menu -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileMenuLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item mb-1"><a class="nav-link" href="{{ route('frontend.home') }}">Home</a></li>
                <li class="nav-item mb-1"><a class="nav-link" href="{{ route('frontend.shop.index') }}">Shop</a></li>
            </ul>
        </div>
    </div>
    
    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success rounded-lg shadow-soft">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-lg shadow-soft">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    
    <!-- Cart side drawer -->
    <div class="offcanvas offcanvas-end offcanvas-modern" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartDrawerLabel">Your Cart</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div id="cartItems" class="mb-3"></div>
            <div class="mt-auto">
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Subtotal</span>
                    <span id="drawerSubtotal" class="fw-semibold">$0.00</span>
                </div>
                <a href="{{ route('frontend.cart.index') }}" class="btn w-100 mb-2" style="background: #6c757d; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">View Cart</a>
                <a href="{{ route('frontend.checkout.index') }}" class="btn w-100" style="background: #000; color: white; border: none; border-radius: 4px; padding: 8px 16px; font-weight: 500; font-size: 14px;">Checkout</a>
            </div>
        </div>
    </div>

    <footer class="site-footer pt-4 mt-4 mt-auto w-100">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center pb-3 flex-column flex-md-row gap-2">
                <div class="footer-heading mb-0">Samir</div>
                <ul class="list-inline mb-0">
                    <li class="list-inline-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                    <li class="list-inline-item"><a href="{{ route('frontend.shop.index') }}">Shop</a></li>
                </ul>
            </div>
            <div class="divider"></div>
            <div class="d-flex justify-content-between align-items-center py-3 flex-column flex-md-row gap-2">
                <div class="small muted">&copy; {{ date('Y') }} Samir. All rights reserved.</div>
                <div class="d-flex gap-3 small">
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Simple cart refresh function
    async function refreshCart(){
        try{
            const res = await fetch('{{ route('frontend.cart.items') }}');
            if(!res.ok) throw new Error('auth?');
            const items = await res.json();
            const list = document.getElementById('cartItems');
            let subtotal = 0;
            list.innerHTML = items.map(item => {
                const line = Number(item.total_price || (item.price * item.quantity));
                subtotal += line;
                return `
                    <div class="cart-item">
                        <div class="cart-thumb">
                            ${item.product?.image_url ? `<div style="width:64px;height:80px;border-radius:10px;overflow:hidden;background:#f6f7f9"><img src="${item.product.image_url}" alt="${item.product?.name||'Product'}" style="width:100%;height:100%;object-fit:cover;"/></div>` : ''}
                        </div>
                        <div>
                            <div class="small fw-semibold">${item.product?.name || 'Product'}</div>
                            <div class="small muted">Qty ${item.quantity} • $${Number(item.price).toFixed(2)}</div>
                        </div>
                        <div class="small fw-semibold">$${line.toFixed(2)}</div>
                    </div>`;
            }).join('');
            document.getElementById('drawerSubtotal').textContent = '$' + subtotal.toFixed(2);
            const count = (items || []).reduce((n,i)=>n + Number(i.quantity||0), 0);
            const badge = document.getElementById('cart-count'); if (badge) badge.textContent = count;
        }catch(e){
            document.getElementById('cartItems').innerHTML = '<div class="muted">Sign in to view your cart.</div>';
        }
    }
    window.refreshCart = refreshCart;

    document.addEventListener('DOMContentLoaded', function(){
        const cartDrawer = document.getElementById('cartDrawer');
        if (cartDrawer){ cartDrawer.addEventListener('show.bs.offcanvas', refreshCart); }
        refreshCart();
        
        // Auto-open cart if session flag is set
        @if(session('open_cart'))
            const offcanvas = new bootstrap.Offcanvas(cartDrawer);
            offcanvas.show();
        @endif
    });
    </script>
    @stack('scripts')
</body>
</html>
