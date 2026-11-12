@extends('layouts.app')

@section('title', 'Projeler & Referanslar - YENİGÜN Elektrik Hizmetleri')

@section('content')
    <!-- BAŞLIK -->
    <div class="bg-dark text-white py-5 text-center border-bottom border-warning">
        <div class="container py-3">
            <h1 class="fw-bold">Tamamlanan Projeler</h1>
            <p class="text-muted">Daha önce başarıyla teslim ettiğimiz işler ve referanslarımız</p>
        </div>
    </div>

    <!-- PROJELER -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="bg-dark text-warning p-5 text-center">
                            <i class="fa-solid fa-building-circle-check fa-4x"></i>
                        </div>
                        <div class="card-body">
                            <span class="badge bg-warning text-dark mb-2">Kurumsal Taahhüt</span>
                            <h5 class="fw-bold">Plaza Elektrik Altyapısı</h5>
                            <p class="text-muted small">12 Katlı iş merkezinin tüm elektrik pano, kablolama ve aydınlatma taahhüt işleri tamamlandı.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="bg-dark text-warning p-5 text-center">
                            <i class="fa-solid fa-store fa-4x"></i>
                        </div>
                        <div class="card-body">
                            <span class="badge bg-warning text-dark mb-2">Aydınlatma</span>
                            <h5 class="fw-bold">Magaza LED Işıklandırma</h5>
                            <p class="text-muted small">Modern mimariye uygun, enerji tasarruflu ray spot ve gizli LED aydınlatma projesi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="bg-dark text-warning p-5 text-center">
                            <i class="fa-solid fa-house-signal fa-4x"></i>
                        </div>
                        <div class="card-body">
                            <span class="badge bg-warning text-dark mb-2">Akıllı Ev</span>
                            <h5 class="fw-bold">Villa Otomasyon Sistemleri</h5>
                            <p class="text-muted small">Müstakil villa için akıllı aydınlatma, güvenlik sensörleri ve otomatik pano kurulumu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection