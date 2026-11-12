@extends('layouts.app')

@section('title', 'Ana Sayfa - YENİGÜN Elektrik Hizmetleri')

@section('content')
    <!-- HERO (KARŞILAMA) BÖLÜMÜ -->
    <header class="bg-dark text-white py-5 border-bottom border-warning">
        <div class="container py-4 text-center">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 fw-bold">7/24 Kesintisiz Destek</span>
            <h1 class="display-4 fw-bold mb-3">Güvenilir Elektrik Arıza & Taahhüt Çözümleri</h1>
            <p class="lead text-muted mx-auto mb-4" style="max-width: 700px;">
                Ev, iş yeri ve endüstriyel tesisleriniz için uzman ekibimizle hızlı, güvenli ve kaliteli elektrik hizmetleri sunuyoruz.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('teklif') }}" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill">Online Teklif Al</a>
                <a href="tel:05000000000" class="btn btn-outline-light btn-lg px-4 rounded-pill">
                    <i class="fa-solid fa-phone me-2"></i>Hemen Ara
                </a>
            </div>
        </div>
    </header>

    <!-- HİZMET KARTLARI -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-warning text-uppercase fw-bold">Hizmetlerimiz</h6>
                <h2 class="fw-bold">Neler Yapıyoruz?</h2>
            </div>
            <div class="row g-4">
                <!-- Kart 1 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <div class="icon-box mb-3 text-warning">
                            <i class="fa-solid fa-wrench fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Arıza & Bakım</h4>
                        <p class="text-muted">Sigorta arızaları, tesisat yenileme ve kısa devre sorunlarına anında müdahale ediyoruz.</p>
                    </div>
                </div>
                <!-- Kart 2 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <div class="icon-box mb-3 text-warning">
                            <i class="fa-regular fa-lightbulb fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Aydınlatma Sistemleri</h4>
                        <p class="text-muted">İç ve dış mekan LED aydınlatma, dekoratif avize ve mağaza ışıklandırma tasarımları.</p>
                    </div>
                </div>
                <!-- Kart 3 -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <div class="icon-box mb-3 text-warning">
                            <i class="fa-solid fa-building-user fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Kurumsal Taahhüt</h4>
                        <p class="text-muted">Bina, fabrika ve ofisler için proje çizimi, altyapı kurulumu ve periyodik kontrol hizmetleri.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection