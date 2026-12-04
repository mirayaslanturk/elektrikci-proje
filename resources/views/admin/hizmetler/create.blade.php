@extends('adminlte::page')

@section('title', 'Yeni Hizmet Ekle - Yönetim Paneli')

@section('content_header')
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h3 class="mb-0">Yeni Hizmet Ekle</h3>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Yönetim</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.hizmetler.index') }}">Hizmetler</a></li>
                <li class="breadcrumb-item active" aria-current="page">Yeni Ekle</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title mb-0">Hizmet Bilgileri</h3>
        </div>

        <form action="{{ route('admin.hizmetler.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('admin.hizmetler._form')
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('admin.hizmetler.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Listeye Dön
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Kaydet
                </button>
            </div>
        </form>
    </div>
@stop
