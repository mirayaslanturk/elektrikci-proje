@extends('layouts.app')

@section('title', 'Blog & Faydalı Bilgiler - YENİGÜN Elektrik Hizmetleri')

@section('content')
    <!-- BAŞLIK -->
    <div class="bg-dark text-white py-5 text-center border-bottom border-warning">
        <div class="container py-3">
            <h1 class="fw-bold">Blog & Elektrik Rehberi</h1>
            <p class="text-muted">Elektrik güvenliği, tasarruf ipuçları ve merak edilenler</p>
        </div>
    </div>

    <!-- BLOG YAZILARI LİSTESİ -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                
                <!-- Blog Yazısı 1 -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fa-solid fa-shield-halved fa-3x text-warning"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-warning text-dark">Güvenlik</span>
                                <small class="text-muted ms-2"><i class="fa-regular fa-calendar me-1"></i> 5 Kasım 2026</small>
                            </div>
                            <h5 class="card-title fw-bold">Evde Elektrik Güvenliği İçin 5 Altın Kural</h5>
                            <p class="card-text text-muted small flex-grow-1">Kaçak akım rölelerinin hayat kurtarıcı önemi ve evinizde alabileceğiniz basit ama etkili önlemler.</p>
                            <a href="#" class="btn btn-outline-dark btn-sm rounded-pill mt-3 fw-bold">Devamını Oku</a>
                        </div>
                    </div>
                </div>

                <!-- Blog Yazısı 2 -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fa-solid fa-lightbulb fa-3x text-warning"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-warning text-dark">Tasarruf</span>
                                <small class="text-muted ms-2"><i class="fa-regular fa-calendar me-1"></i> 2 Kasım 2026</small>
                            </div>
                            <h5 class="card-title fw-bold">Elektrik Faturalarını Düşürmenin Yolları</h5>
                            <p class="card-text text-muted small flex-grow-1">LED aydınlatmaya geçişin önemi, tasarruflu ev aletleri kullanımı ve faturanızı düşürecek pratik ipuçları.</p>
                            <a href="#" class="btn btn-outline-dark btn-sm rounded-pill mt-3 fw-bold">Devamını Oku</a>
                        </div>
                    </div>
                </div>

                <!-- Blog Yazısı 3 -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fa-solid fa-triangle-exclamation fa-3x text-warning"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-warning text-dark">Arıza & Bakım</span>
                                <small class="text-muted ms-2"><i class="fa-regular fa-calendar me-1"></i> 28 Ekim 2026</small>
                            </div>
                            <h5 class="card-title fw-bold">Sigorta Sürekli Atıyorsa Ne Yapmalısınız?</h5>
                            <p class="card-text text-muted small flex-grow-1">Sigorta atmasının temel nedenleri, aşırı yüklenmeler ve ne zaman profesyonel destek almanız gerektiği.</p>
                            <a href="#" class="btn btn-outline-dark btn-sm rounded-pill mt-3 fw-bold">Devamını Oku</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection