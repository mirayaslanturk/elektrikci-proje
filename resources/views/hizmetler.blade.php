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
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <i class="fa-solid fa-wrench fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">Elektrik Arıza & Tamir</h4>
                        <p class="text-muted">Sigorta atması, pano arızaları, hat kısa devreleri ve acil elektrik sorunlarına 7/24 hızlı müdahale.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <i class="fa-regular fa-lightbulb fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">Aydınlatma Tasarımı</h4>
                        <p class="text-muted">Ev, bahçe, ofis ve bina dış cepheleri için özel tasarlanmış modern LED ve dekoratif aydınlatma kurulumları.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <i class="fa-solid fa-building-user fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">Taahhüt & Projelendirme</h4>
                        <p class="text-muted">Sıfırdan inşaat elektrik altyapısı döşeme, plan çizimi ve resmi kabul işlemleri desteği.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <i class="fa-solid fa-plug fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">Priz & Anahtar Montajı</h4>
                        <p class="text-muted">Eski priz ve anahtarların yenilenmesi, ek priz çekimi ve güç hatlarının güvenli dağıtılması.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <i class="fa-solid fa-network-wired fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">İnternet & Zayıf Akım</h4>
                        <p class="text-muted">İnternet kablo çekimi, DIAFON sistemleri, güvenlik kamerası tesisatı ve zayıf akım çözümleri.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center">
                        <i class="fa-solid fa-charging-station fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">Elektrikli Araç Şarj Kurulumu</h4>
                        <p class="text-muted">Ev ve iş yerlerinize özel Wallbox / elektrikli araç şarj istasyonu kurulum ve altyapı hizmeti.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection