<div class="row g-4">
    @forelse ($hizmetler as $hizmet)
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 text-center">
                <div class="icon-box mb-3 text-warning">
                    <i class="{{ $hizmet->ikon }}" style="font-size: 3rem;"></i>
                </div>
                <h4 class="fw-bold">{{ $hizmet->baslik }}</h4>
                <p class="text-muted mb-0">{{ $hizmet->kisa_aciklama }}</p>
            </div>
        </div>
    @empty
        <div class="col-12 text-center">
            <p class="text-muted mb-0">Şu anda listelenecek aktif hizmet bulunmamaktadır.</p>
        </div>
    @endforelse
</div>
