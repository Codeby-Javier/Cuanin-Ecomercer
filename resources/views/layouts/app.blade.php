<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cuanin - Belanja Online</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <meta name="description" content="Cuanin - Marketplace sederhana untuk jual beli produk fisik dan digital.">
    <meta name="keywords" content="cuanin, marketplace, produk digital, belanja online, toko online">
    <meta property="og:title" content="Cuanin">
    <meta property="og:description" content="Marketplace sederhana untuk jual beli produk fisik dan digital.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('favicon.ico') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .bg-gradient-cuannin {
            background: linear-gradient(135deg, #6f42c1, #20c997);
        }
        .text-gradient-cuannin {
            background: linear-gradient(135deg, #6f42c1, #20c997);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient-cuannin">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-bag-fill"></i><span>Cuanin</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbars" aria-controls="navbars" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbars">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}" title="Home"><i class="bi bi-house"></i></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}" title="Kategori"><i class="bi bi-grid"></i></a></li>
                @auth
                @php $cartCount = \App\Models\Cart::firstWhere('user_id', auth()->id())?->items()?->count() ?? 0; @endphp
                <li class="nav-item position-relative">
                    <a class="nav-link" href="{{ route('wishlist.index') }}" title="Wishlist"><i class="bi bi-cart"></i></a>
                    @if($cartCount>0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $cartCount }}</span>
                    @endif
                </li>
                @endauth
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}" title="Login"><i class="bi bi-box-arrow-in-right"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}" title="Register"><i class="bi bi-person-plus"></i></a></li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i><span class="d-none d-lg-inline">Profil</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person-lines-fill me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard.buyer') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Pembeli</a></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard.seller') }}"><i class="bi bi-speedometer me-2"></i>Dashboard Penjual</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="px-3">@csrf<button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="py-4 bg-light mt-5">
        <div class="container text-center">
            <div class="fw-bold text-gradient-cuannin">Cuanin</div>
            <div class="text-muted">&copy; {{ date('Y') }} Cuanin &middot; <a href="https://instagram.com/ibnu.jz" target="_blank">Copyright by @ibnu.jz</a></div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>


