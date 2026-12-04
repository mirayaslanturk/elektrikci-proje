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
            @include('partials.hizmet-kartlari', ['hizmetler' => $hizmetler])
        </div>
    </section>
@endsection