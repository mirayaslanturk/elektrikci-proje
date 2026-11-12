@extends('layouts.app')

@section('title', 'Teklif Al - YENİGÜN Elektrik Hizmetleri')

@section('content')
    <!-- BAŞLIK -->
    <div class="bg-dark text-white py-5 text-center border-bottom border-warning">
        <div class="container py-3">
            <h1 class="fw-bold">Online Servis & Teklif Talebi</h1>
            <p class="text-muted">Formu doldurun, en kısa sürede fiyat teklifimizi iletelim.</p>
        </div>
    </div>

    <!-- FORM -->
    <section class="py-5 bg-light">
        <div class="container" style="max-width: 700px;">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm p-4 rounded-4">
                <form action="{{ route('teklif.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Adınız Soyadınız</label>
                            <input type="text" name="ad_soyad" class="form-control" placeholder="Örn: Ahmet Yılmaz" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Telefon Numarası</label>
                            <input type="tel" name="telefon" class="form-control" placeholder="Örn: 05xx xxx xx xx" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Hizmet Türü</label>
                            <select name="hizmet_turu" class="form-select" required>
                                <option value="">Bir Hizmet Seçin...</option>
                                <option value="Elektrik Arızası">Elektrik Arızası & Bakım</option>
                                <option value="Aydınlatma">Aydınlatma & Montaj</option>
                                <option value="Kurumsal Taahhüt">Kurumsal Taahhüt / Tesisat</option>
                                <option value="Diğer">Diğer İşler</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Talep / Arıza Detayı</label>
                            <textarea name="detay" class="form-control" rows="4" placeholder="Yapılacak işi veya arızayı kısaca tarif ediniz..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 rounded-pill">Teklif Talebini Gönder</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection