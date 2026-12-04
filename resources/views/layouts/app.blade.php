<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Elektrikçi - Kurumsal & Profesyonel Elektrik Hizmetleri')</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome İkon Kütüphanesi -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap Icons Kütüphanesi -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <!-- Özel Tasarım Dosyamız -->
    <link rel="stylesheet" href="{{ asset('css/stil.css') }}">
</head>
<body>

    <!-- ÜST MENÜ (NAVBAR) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="{{ route('home') }}">
                <i class="fa-solid fa-bolt me-2"></i>YENİGÜN Hizmetleri
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Ana Sayfa</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('hakkimizda') ? 'active' : '' }}" href="{{ route('hakkimizda') }}">Hakkımızda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('hizmetler') ? 'active' : '' }}" href="{{ route('hizmetler') }}">Hizmetler</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('projeler') ? 'active' : '' }}" href="{{ route('projeler') }}">Projeler</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('iletisim') ? 'active' : '' }}" href="{{ route('iletisim') }}">İletişim</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-warning btn-sm text-dark fw-bold px-3 rounded-pill" href="{{ route('teklif') }}">Teklif Al</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- SAYFA İÇERİĞİ -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER (ALT BİLGİ) -->
    <footer class="bg-dark text-white py-4 border-top border-secondary">
        <div class="container text-center">
            <p class="mb-0 text-muted">&copy; 2026 Elektrik Hizmetleri. Tüm Hakkı Saklıdır.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>