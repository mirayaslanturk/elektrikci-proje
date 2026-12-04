<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teklif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeklifController extends Controller
{
    /**
     * Display a listing of quote requests and contact messages.
     */
    public function index(Request $request): View
    {
        $arama = trim((string) $request->query('q', ''));
        $hizmetTuru = trim((string) $request->query('hizmet_turu', ''));

        $teklifler = Teklif::query()
            ->when($arama !== '', function ($query) use ($arama): void {
                $query->where(function ($subQuery) use ($arama): void {
                    $subQuery->where('ad_soyad', 'like', "%{$arama}%")
                        ->orWhere('telefon', 'like', "%{$arama}%")
                        ->orWhere('hizmet_turu', 'like', "%{$arama}%")
                        ->orWhere('detay', 'like', "%{$arama}%");
                });
            })
            ->when($hizmetTuru !== '', function ($query) use ($hizmetTuru): void {
                $query->where('hizmet_turu', $hizmetTuru);
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $hizmetTurleri = Teklif::query()
            ->select('hizmet_turu')
            ->distinct()
            ->orderBy('hizmet_turu')
            ->pluck('hizmet_turu');

        return view('admin.teklifler.index', compact('teklifler', 'hizmetTurleri', 'arama', 'hizmetTuru'));
    }

    /**
     * Remove the specified quote request from storage.
     */
    public function destroy(Teklif $teklif): RedirectResponse
    {
        $teklif->delete();

        return redirect()
            ->route('admin.teklifler.index')
            ->with('success', 'Talep kaydı başarıyla silindi.');
    }
}
