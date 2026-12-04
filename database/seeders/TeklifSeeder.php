<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teklif;

class TeklifSeeder extends Seeder
{
    public function run(): void
    {
        Teklif::firstOrCreate(
            [
                'ad_soyad' => 'Ahmet Yılmaz',
                'telefon' => '0555 111 22 33',
            ],
            [
                'hizmet_turu' => 'Elektrik Tesisatı',
                'detay' => '3+1 daire için komple elektrik tesisatı yenileme teklifi.',
            ]
        );

        Teklif::firstOrCreate(
            [
                'ad_soyad' => 'Ayşe Kaya',
                'telefon' => '0532 444 55 66',
            ],
            [
                'hizmet_turu' => 'Pano Arıza ve Bakım',
                'detay' => 'İş yeri ana sigorta panosu değişimi ve kaçak akım rölesi montajı.',
            ]
        );
    }
}