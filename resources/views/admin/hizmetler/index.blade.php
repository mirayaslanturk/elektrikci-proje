@extends('adminlte::page')

@section('title', 'Hizmetler - Yönetim Paneli')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h3 class="mb-0">Hizmetler</h3>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Yönetim</a></li>
                <li class="breadcrumb-item active" aria-current="page">Hizmetler</li>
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

    <div class="card card-primary card-outline">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Kayıtlı Hizmetler</h3>
            <a href="{{ route('admin.hizmetler.create') }}" class="btn btn-primary btn-sm ms-auto">
                <i class="bi bi-plus-lg me-1"></i>Yeni Hizmet Ekle
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Sıra</th>
                            <th style="width: 190px;">İkon</th>
                            <th>Başlık</th>
                            <th>Kısa Açıklama</th>
                            <th style="width: 110px;">Durum</th>
                            <th class="text-end" style="width: 170px;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hizmetler as $hizmet)
                            <tr>
                                <td><span class="badge text-bg-light border">{{ $hizmet->sira }}</span></td>
                                <td>
                                    <span class="d-inline-flex align-items-center gap-2">
                                        <i class="{{ $hizmet->ikon }} fs-5 text-primary"></i>
                                        <code class="small">{{ $hizmet->ikon }}</code>
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $hizmet->baslik }}</td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($hizmet->kisa_aciklama, 80) }}</td>
                                <td>
                                    @if ($hizmet->aktif_mi)
                                        <span class="badge text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Pasif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.hizmetler.edit', $hizmet) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square me-1"></i>Düzenle
                                        </a>
                                        <form action="{{ route('admin.hizmetler.destroy', $hizmet) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bu hizmeti silmek istediğinize emin misiniz?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash me-1"></i>Sil
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Henüz kayıtlı bir hizmet bulunmuyor.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($hizmetler->hasPages())
            <div class="card-footer clearfix">
                <div class="float-end">
                    {{ $hizmetler->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@stop
