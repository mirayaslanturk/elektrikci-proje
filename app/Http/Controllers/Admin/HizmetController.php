<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hizmet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HizmetController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index(): View
    {
        $hizmetler = Hizmet::query()
            ->sirali()
            ->paginate(10);

        return view('admin.hizmetler.index', compact('hizmetler'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        return view('admin.hizmetler.create');
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateHizmet($request);

        Hizmet::create($validated);

        return redirect()
            ->route('admin.hizmetler.index')
            ->with('success', 'Hizmet başarıyla eklendi.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Hizmet $hizmet): View
    {
        return view('admin.hizmetler.edit', compact('hizmet'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Hizmet $hizmet): RedirectResponse
    {
        $validated = $this->validateHizmet($request);

        $hizmet->update($validated);

        return redirect()
            ->route('admin.hizmetler.index')
            ->with('success', 'Hizmet başarıyla güncellendi.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Hizmet $hizmet): RedirectResponse
    {
        $hizmet->delete();

        return redirect()
            ->route('admin.hizmetler.index')
            ->with('success', 'Hizmet başarıyla silindi.');
    }

    /**
     * Validate and normalize incoming service form data.
     *
     * @return array{baslik: string, kisa_aciklama: string, ikon: string, aktif_mi: bool, sira: int}
     */
    private function validateHizmet(Request $request): array
    {
        $validated = $request->validate(
            [
                'baslik' => ['required', 'string', 'max:255'],
                'kisa_aciklama' => ['required', 'string', 'max:1000'],
                'ikon' => ['nullable', 'string', 'max:100'],
                'aktif_mi' => ['nullable', 'boolean'],
                'sira' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ],
            [
                'baslik.required' => 'Hizmet başlığı alanı zorunludur.',
                'baslik.string' => 'Hizmet başlığı metin formatında olmalıdır.',
                'baslik.max' => 'Hizmet başlığı en fazla 255 karakter olabilir.',
                'kisa_aciklama.required' => 'Kısa açıklama alanı zorunludur.',
                'kisa_aciklama.string' => 'Kısa açıklama metin formatında olmalıdır.',
                'kisa_aciklama.max' => 'Kısa açıklama en fazla 1000 karakter olabilir.',
                'ikon.string' => 'İkon sınıfı metin formatında olmalıdır.',
                'ikon.max' => 'İkon sınıfı en fazla 100 karakter olabilir.',
                'aktif_mi.boolean' => 'Aktiflik durumu geçerli bir değer olmalıdır.',
                'sira.integer' => 'Sıra numarası tam sayı olmalıdır.',
                'sira.min' => 'Sıra numarası en az 0 olabilir.',
                'sira.max' => 'Sıra numarası en fazla 9999 olabilir.',
            ]
        );

        return [
            'baslik' => $validated['baslik'],
            'kisa_aciklama' => $validated['kisa_aciklama'],
            'ikon' => filled($validated['ikon'] ?? null) ? trim((string) $validated['ikon']) : 'bi bi-lightning-charge',
            'aktif_mi' => $request->boolean('aktif_mi'),
            'sira' => (int) ($validated['sira'] ?? 0),
        ];
    }
}
