<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teklif;

class TeklifController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ad_soyad' => 'required|string|max:255',
            'telefon' => 'required|string|max:50',
            'hizmet_turu' => 'required|string|max:255',
            'detay' => 'required|string',
        ]);

        Teklif::create($validated);

        return redirect()->route('teklif')->with('success', 'Teklif talebiniz başarıyla alındı! En kısa sürede dönüş yapılacaktır.');
    }

    public function storeIletisim(Request $request)
    {
        $validated = $request->validate([
            'ad_soyad' => 'required|string|max:255',
            'telefon' => 'required|string|max:50',
            'mesaj' => 'required|string',
        ]);

        Teklif::create([
            'ad_soyad' => $validated['ad_soyad'],
            'telefon' => $validated['telefon'],
            'hizmet_turu' => 'İletişim Mesajı',
            'detay' => $validated['mesaj'],
        ]);

        return redirect()->route('iletisim')->with('success', 'Mesajınız başarıyla iletildi! En kısa sürede size dönüş yapacağız.');
    }
}