@extends('layouts.app')

@section('title', 'İletişim & Konum - YENİGÜN ELEKTRİK')

@section('content')
    <!-- BAŞLIK -->
    <div class="bg-dark text-white py-5 text-center border-bottom border-warning">
        <div class="container py-3">
            <h1 class="fw-bold">İletişim & Konum</h1>
            <p class="text-muted">Bize dilediğiniz zaman ulaşabilirsiniz</p>
        </div>
    </div>

    <!-- İLETİŞİM İÇERİK -->
    <section class="py-5">
        <div class="container">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- İLETİŞİM BİLGİLERİ VE FORM -->
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm p-4 h-100">
                        <h4 class="fw-bold mb-4">İletişim Bilgileri</h4>
                        <div class="d-flex mb-3">
                            <i class="fa-solid fa-location-dot fa-2x text-warning me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Adres</h6>
                                <p class="text-muted mb-0">Merkez Mah. Elektrikçiler Cad. No:12/A, Aydın</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <i class="fa-solid fa-phone fa-2x text-warning me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">Telefon</h6>
                                <p class="text-muted mb-0">0506 179 08 62</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <i class="fa-solid fa-envelope fa-2x text-warning me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">E-Posta</h6>
                                <p class="text-muted mb-0">ugurcanyenigun@gmail.com</p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Bize Mesaj Gönderin</h5>
                        <form action="{{ route('iletisim.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <input type="text" class="form-control" name="ad_soyad" placeholder="Adınız Soyadınız" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" name="telefon" placeholder="Telefon Numaranız" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" name="mesaj" rows="3" placeholder="Mesajınız..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Gönder</button>
                        </form>
                    </div>
                </div>

                <!-- HARİTA MODÜLÜ -->
                <div class="col-md-7">
                    <div class="card border-0 shadow-sm overflow-hidden h-100" style="min-height: 450px;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093747!2d144.95373531531615!3d-37.81627977975171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4c2b349649%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2str!4v1614073356891!5m2!1sen!2str" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
