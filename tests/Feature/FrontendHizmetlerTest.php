<?php

namespace Tests\Feature;

use App\Models\Hizmet;
use Database\Seeders\HizmetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendHizmetlerTest extends TestCase
{
    use RefreshDatabase;

    public function test_hizmet_seeder_populates_all_six_services(): void
    {
        $this->seed(HizmetSeeder::class);

        $this->assertDatabaseCount('hizmetler', 6);
        $this->assertDatabaseHas('hizmetler', ['baslik' => 'Priz & Anahtar Montajı']);
        $this->assertDatabaseHas('hizmetler', ['baslik' => 'İnternet & Zayıf Akım']);
    }

    public function test_home_and_hizmetler_display_only_active_services_in_order(): void
    {
        $this->seed(HizmetSeeder::class);

        Hizmet::create([
            'baslik' => 'Pasif Gizli Hizmet',
            'kisa_aciklama' => 'Bu hizmet ön yüzde görünmemelidir.',
            'ikon' => 'bi bi-eye-slash',
            'aktif_mi' => false,
            'sira' => 99,
        ]);

        foreach ([route('home'), route('hizmetler')] as $url) {
            $response = $this->get($url);

            $response->assertOk()
                ->assertSeeInOrder([
                    'Elektrik Arıza & Tamir',
                    'Aydınlatma Tasarımı',
                    'Taahhüt & Projelendirme',
                    'Priz & Anahtar Montajı',
                    'İnternet & Zayıf Akım',
                    'Elektrikli Araç Şarj Kurulumu',
                ])
                ->assertDontSee('Pasif Gizli Hizmet');
        }
    }
}
