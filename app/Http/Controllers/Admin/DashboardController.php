<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hizmet;
use App\Models\Teklif;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard summary.
     */
    public function __invoke(): View
    {
        $toplamKayit = Teklif::count();
        $toplamIletisim = Teklif::where('hizmet_turu', 'İletişim Mesajı')->count();
        $toplamTeklif = $toplamKayit - $toplamIletisim;
        $aktifHizmet = Hizmet::where('aktif_mi', true)->count();
        $toplamHizmet = Hizmet::count();
        $sonTeklifler = Teklif::query()->orderByDesc('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'toplamKayit',
            'toplamTeklif',
            'toplamIletisim',
            'aktifHizmet',
            'toplamHizmet',
            'sonTeklifler',
        ));
    }
}
