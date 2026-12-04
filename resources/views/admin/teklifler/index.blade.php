@extends('adminlte::page')

@section('title', 'Teklifler & Mesajlar - Yönetim Paneli')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h3 class="mb-0">Teklifler & İletişim Mesajları</h3>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Yönetim</a></li>
                <li class="breadcrumb-item active" aria-current="page">Teklifler</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
        </div>
    @endif

    <div class="card card-primary card-outline mb-4">
        <div class="card-body">
            <form action="{{ route('admin.teklifler.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="q" class="form-label mb-1">Ara</label>
                    <input type="text"
                           id="q"
                           name="q"
                           value="{{ $arama }}"
                           class="form-control"
                           placeholder="Ad soyad, telefon veya detay...">
                </div>
                <div class="col-md-4">
                    <label for="hizmet_turu" class="form-label mb-1">Hizmet Türü</label>
                    <select id="hizmet_turu" name="hizmet_turu" class="form-select">
                        <option value="">Tümü</option>
                        @foreach ($hizmetTurleri as $tur)
                            <option value="{{ $tur }}" @selected($hizmetTuru === $tur)>{{ $tur }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>Filtrele
                    </button>
                    @if ($arama !== '' || $hizmetTuru !== '')
                        <a href="{{ route('admin.teklifler.index') }}" class="btn btn-outline-secondary">
                            Temizle
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card card-primary card-outline">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Gelen Talepler ({{ $teklifler->total() }})</h3>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 65px;">#</th>
                            <th style="width: 180px;">Ad Soyad</th>
                            <th style="width: 150px;">Telefon</th>
                            <th style="width: 180px;">Hizmet Türü</th>
                            <th>Detay / Mesaj</th>
                            <th style="width: 145px;">Tarih</th>
                            <th class="text-end" style="width: 95px;">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teklifler as $teklif)
                            <tr>
                                <td><span class="badge text-bg-light border">{{ $teklif->id }}</span></td>
                                <td class="fw-semibold">{{ $teklif->ad_soyad }}</td>
                                <td>
                                    <a href="tel:{{ $teklif->telefon }}" class="text-decoration-none">
                                        <i class="bi bi-telephone me-1"></i>{{ $teklif->telefon }}
                                    </a>
                                </td>
                                <td>
                                    @if ($teklif->hizmet_turu === 'İletişim Mesajı')
                                        <span class="badge text-bg-info">{{ $teklif->hizmet_turu }}</span>
                                    @else
                                        <span class="badge text-bg-warning">{{ $teklif->hizmet_turu }}</span>
                                    @endif
                                </td>
                                <td>{{ $teklif->detay }}</td>
                                <td class="small text-muted">{{ $teklif->created_at?->format('d.m.Y H:i') ?? '-' }}</td>
                                <td class="text-end">
                                    <form action="{{ route('admin.teklifler.destroy', $teklif) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bu talebi silmek istediğinize emin misiniz?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash me-1"></i>Sil
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Kriterlere uygun talep kaydı bulunamadı.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($teklifler->hasPages())
            <div class="card-footer clearfix">
                <div class="float-end">
                    {{ $teklifler->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@stop
