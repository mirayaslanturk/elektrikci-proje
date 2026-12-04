<?php

namespace Database\Seeders;

use App\Models\Hizmet;
use Illuminate\Database\Seeder;

class HizmetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hizmetler = [
            [
                'baslik' => 'Elektrik Arıza & Tamir',
                'kisa_aciklama' => 'Sigorta atması, pano arızaları, hat kısa devreleri ve acil elektrik sorunlarına 7/24 hızlı müdahale.',
                'ikon' => 'bi bi-wrench',
                'aktif_mi' => true,
                'sira' => 1,
            ],
            [
                'baslik' => 'Aydınlatma Tasarımı',
                'kisa_aciklama' => 'Ev, bahçe, ofis ve bina dış cepheleri için özel tasarlanmış modern LED ve dekoratif aydınlatma kurulumları.',
                'ikon' => 'bi bi-lightbulb',
                'aktif_mi' => true,
                'sira' => 2,
            ],
            [
                'baslik' => 'Taahhüt & Projelendirme',
                'kisa_aciklama' => 'Sıfırdan inşaat elektrik altyapısı döşeme, plan çizimi ve resmi kabul işlemleri desteği.',
                'ikon' => 'bi bi-building',
                'aktif_mi' => true,
                'sira' => 3,
            ],
            [
                'baslik' => 'Priz & Anahtar Montajı',
                'kisa_aciklama' => 'Eski priz ve anahtarların yenilenmesi, ek priz çekimi ve güç hatlarının güvenli dağıtılması.',
                'ikon' => 'bi bi-plug',
                'aktif_mi' => true,
                'sira' => 4,
            ],
            [
                'baslik' => 'İnternet & Zayıf Akım',
                'kisa_aciklama' => 'İnternet kablo çekimi, DIAFON sistemleri, güvenlik kamerası tesisatı ve zayıf akım çözümleri.',
                'ikon' => 'bi bi-router',
                'aktif_mi' => true,
                'sira' => 5,
            ],
            [
                'baslik' => 'Elektrikli Araç Şarj Kurulumu',
                'kisa_aciklama' => 'Ev ve iş yerlerinize özel Wallbox / elektrikli araç şarj istasyonu kurulum ve altyapı hizmeti.',
                'ikon' => 'bi bi-ev-station',
                'aktif_mi' => true,
                'sira' => 6,
            ],
        ];

        foreach ($hizmetler as $hizmet) {
            Hizmet::updateOrCreate(
                ['baslik' => $hizmet['baslik']],
                $hizmet
            );
        }
    }
}
