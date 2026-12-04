<?php

namespace Tests\Feature\Admin;

use App\Models\Teklif;
use Database\Seeders\HizmetSeeder;
use Database\Seeders\TeklifSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeklifYonetimTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_counts_and_recent_requests(): void
    {
        $this->seed([HizmetSeeder::class, TeklifSeeder::class]);

        $response = $this->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Yönetim Paneli')
            ->assertSee('Ahmet Yılmaz')
            ->assertSee('Ayşe Kaya');
    }

    public function test_teklifler_index_lists_and_filters_requests(): void
    {
        $this->seed(TeklifSeeder::class);

        Teklif::create([
            'ad_soyad' => 'Mehmet Demir',
            'telefon' => '0544 777 88 99',
            'hizmet_turu' => 'İletişim Mesajı',
            'detay' => 'Aydın merkez için fiyat almak istiyorum.',
        ]);

        $this->get(route('admin.teklifler.index'))
            ->assertOk()
            ->assertSee('Ahmet Yılmaz')
            ->assertSee('Mehmet Demir');

        $this->get(route('admin.teklifler.index', ['hizmet_turu' => 'İletişim Mesajı']))
            ->assertOk()
            ->assertSee('Mehmet Demir')
            ->assertDontSee('Ahmet Yılmaz');

        $this->get(route('admin.teklifler.index', ['q' => 'Ayşe']))
            ->assertOk()
            ->assertSee('Ayşe Kaya')
            ->assertDontSee('Ahmet Yılmaz');
    }

    public function test_teklif_can_be_deleted_from_admin_panel(): void
    {
        $teklif = Teklif::create([
            'ad_soyad' => 'Silinecek Müşteri',
            'telefon' => '0500 000 00 00',
            'hizmet_turu' => 'Aydınlatma',
            'detay' => 'Test silme kaydı',
        ]);

        $response = $this->delete(route('admin.teklifler.destroy', $teklif));

        $response->assertRedirect(route('admin.teklifler.index'));
        $this->assertDatabaseMissing('teklifler', ['id' => $teklif->id]);
    }
}
