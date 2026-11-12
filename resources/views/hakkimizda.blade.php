@extends('layouts.app')

@section('title', 'Hakkımızda - YENİGÜN Elektrik Hizmetleri')

@section('content')
    <!-- BAŞLIK -->
    <div class="bg-dark text-white py-5 text-center border-bottom border-warning">
        <div class="container py-3">
            <h1 class="fw-bold">Hakkımızda</h1>
            <p class="text-muted">Güvenli, kaliteli ve tecrübeli elektrik hizmetleri</p>
        </div>
    </div>

    <!-- İÇERİK -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h6 class="text-warning text-uppercase fw-bold">Kurumsal Kimliğimiz</h6>
                    <h2 class="fw-bold mb-4">Yılların Tecrübesiyle Güvenli Elektrik Çözümleri</h2>
                    <p class="text-muted">Elektrik arıza, bakım, montaj ve taahhüt alanlarında uzun yıllardır müşterilerimize kesintisiz ve güvenli hizmet sunuyoruz. İşletmemiz, müşteri memnuniyetini ve can/mal güvenliğini her zaman en ön planda tutar.</p>
                    <div class="row g-3 mt-3">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-check-circle fa-2x text-warning me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">7/24 Hizmet</h6>
                                    <small class="text-muted">Acil arıza müdahale</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-shield-halved fa-2x text-warning me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Garantili İşçilik</h6>
                                    <small class="text-muted">%100 Güven standartları</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="bg-light p-5 rounded-4 shadow-sm border border-warning">
                        <i class="fa-solid fa-user-gear fa-6x text-warning mb-3"></i>
                        <h4 class="fw-bold">Uzman Ekip & Profesyonel Ekipman</h4>
                        <p class="text-muted mb-0">Son teknoloji ölçüm cihazları ve alanında eğitimli kadromuzla elektrik problemlerinize kalıcı çözümler üretiyoruz.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection