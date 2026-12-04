@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="fw-semibold mb-1">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>Lütfen formdaki hataları düzeltin:
        </div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label for="baslik" class="form-label">Hizmet Başlığı <span class="text-danger">*</span></label>
        <input type="text"
               id="baslik"
               name="baslik"
               value="{{ old('baslik', $hizmet->baslik ?? '') }}"
               class="form-control @error('baslik') is-invalid @enderror"
               placeholder="Örn: Elektrik Arıza & Tamir"
               required>
        @error('baslik')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="sira" class="form-label">Görüntüleme Sırası</label>
        <input type="number"
               id="sira"
               name="sira"
               min="0"
               max="9999"
               value="{{ old('sira', $hizmet->sira ?? 0) }}"
               class="form-control @error('sira') is-invalid @enderror">
        @error('sira')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="kisa_aciklama" class="form-label">Kısa Açıklama <span class="text-danger">*</span></label>
        <textarea id="kisa_aciklama"
                  name="kisa_aciklama"
                  rows="4"
                  class="form-control @error('kisa_aciklama') is-invalid @enderror"
                  placeholder="Hizmetin kapsamını kısaca açıklayın..."
                  required>{{ old('kisa_aciklama', $hizmet->kisa_aciklama ?? '') }}</textarea>
        @error('kisa_aciklama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="ikon" class="form-label">İkon Sınıfı</label>
        <input type="text"
               id="ikon"
               name="ikon"
               value="{{ old('ikon', $hizmet->ikon ?? 'bi bi-lightning-charge') }}"
               class="form-control @error('ikon') is-invalid @enderror"
               placeholder="Örn: bi bi-wrench">
        <div class="form-text">Bootstrap Icons sınıfı girin (ör. <code>bi bi-wrench</code>, <code>bi bi-lightbulb</code>).</div>
        @error('ikon')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check form-switch mt-md-4">
            <input type="checkbox"
                   id="aktif_mi"
                   name="aktif_mi"
                   value="1"
                   class="form-check-input @error('aktif_mi') is-invalid @enderror"
                   @checked(old('aktif_mi', $hizmet->aktif_mi ?? true))>
            <label for="aktif_mi" class="form-check-label">Hizmet Aktif (Yayında)</label>
            @error('aktif_mi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
