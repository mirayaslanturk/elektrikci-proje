@extends('layouts.app')

@section('title', 'Hizmetlerimiz - YENİGÜN Elektrik Hizmetleri')

@section('content')
    <!-- BAŞLIK -->
    <div class="bg-dark text-white py-5 text-center border-bottom border-warning">
        <div class="container py-3">
            <h1 class="fw-bold">Hizmetlerimiz</h1>
            <p class="text-muted">İhtiyacınıza özel profesyonel elektrik çözümleri</p>
        </div>
    </div>

    <!-- HİZMET LİSTESİ -->
    <section class="py-5 bg-light">
        <div class="container">
            @include('partials.hizmet-kartlari', ['hizmetler' => $hizmetler])
        </div>
    </section>
@endsection