@extends('adminlte::page')

@section('title', 'Yönetim Paneli - YENİGÜN Elektrik')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h3 class="mb-0">Yönetim Paneli</h3>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" target="_blank">Siteyi Gör</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $toplamKayit }}</h3>
                    <p>Toplam Talep & Mesaj</p>
                </div>
                <i class="small-box-icon bi bi-envelope-paper-fill"></i>
                <a href="{{ route('admin.teklifler.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Tümünü Gör <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $toplamTeklif }}</h3>
                    <p>Teklif Talepleri</p>
                </div>
                <i class="small-box-icon bi bi-file-earmark-text-fill"></i>
                <a href="{{ route('admin.teklifler.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    Talepleri İncele <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>{{ $toplamIletisim }}</h3>
                    <p>İletişim Mesajları</p>
                </div>
                <i class="small-box-icon bi bi-chat-dots-fill"></i>
                <a href="{{ route('admin.teklifler.index', ['hizmet_turu' => 'İletişim Mesajı']) }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    Mesajları Gör <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $aktifHizmet }} <small class="fs-6">/ {{ $toplamHizmet }}</small></h3>
                    <p>Aktif Hizmet</p>
                </div>
                <i class="small-box-icon bi bi-lightning-charge-fill"></i>
                <a href="{{ route('admin.hizmetler.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Hizmetleri Yönet <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="card card-primary card-outline">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Son Gelen Teklif ve İletişim Talepleri</h3>
            <a href="{{ route('admin.teklifler.index') }}" class="btn btn-primary btn-sm ms-auto">
                <i class="bi bi-list-ul me-1"></i>Tüm Talepler
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Ad Soyad</th>
                            <th>Telefon</th>
                            <th>Tür</th>
                            <th>Detay / Mesaj</th>
                            <th style="width: 150px;">Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sonTeklifler as $teklif)
                            <tr>
                                <td>{{ $teklif->id }}</td>
                                <td class="fw-semibold">{{ $teklif->ad_soyad }}</td>
                                <td><a href="tel:{{ $teklif->telefon }}" class="text-decoration-none">{{ $teklif->telefon }}</a></td>
                                <td>
                                    @if ($teklif->hizmet_turu === 'İletişim Mesajı')
                                        <span class="badge text-bg-info">{{ $teklif->hizmet_turu }}</span>
                                    @else
                                        <span class="badge text-bg-warning">{{ $teklif->hizmet_turu }}</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($teklif->detay, 90) }}</td>
                                <td class="small text-muted">{{ $teklif->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Henüz gelen teklif veya iletişim talebi bulunmuyor.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
