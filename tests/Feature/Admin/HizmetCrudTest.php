<?php

namespace Tests\Feature\Admin;

use App\Models\Hizmet;
use Database\Seeders\HizmetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HizmetCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_successfully(): void
    {
        $response = $this->get('/admin');

        $response->assertOk()
            ->assertSee('Yönetim Paneli')
            ->assertSee('Aktif Hizmet');
    }

    public function test_hizmetler_index_displays_seeded_services(): void
    {
        $this->seed(HizmetSeeder::class);

        $response = $this->get(route('admin.hizmetler.index'));

        $response->assertOk()
            ->assertSee('Elektrik Arıza & Tamir')
            ->assertSee('Aydınlatma Tasarımı');
    }

    public function test_create_page_renders_successfully(): void
    {
        $response = $this->get(route('admin.hizmetler.create'));

        $response->assertOk()
            ->assertSee('Yeni Hizmet Ekle');
    }

    public function test_store_validates_with_turkish_messages(): void
    {
        $response = $this->post(route('admin.hizmetler.store'), [
            'baslik' => '',
            'kisa_aciklama' => '',
        ]);

        $response->assertSessionHasErrors([
            'baslik' => 'Hizmet başlığı alanı zorunludur.',
            'kisa_aciklama' => 'Kısa açıklama alanı zorunludur.',
        ]);
    }

    public function test_store_creates_a_new_hizmet(): void
    {
        $response = $this->post(route('admin.hizmetler.store'), [
            'baslik' => 'Pano Yenileme',
            'kisa_aciklama' => 'Eski sigorta panolarının güvenli modern panolarla değiştirilmesi.',
            'ikon' => 'bi bi-lightning-charge',
            'aktif_mi' => '1',
            'sira' => 5,
        ]);

        $response->assertRedirect(route('admin.hizmetler.index'));

        $this->assertDatabaseHas('hizmetler', [
            'baslik' => 'Pano Yenileme',
            'ikon' => 'bi bi-lightning-charge',
            'aktif_mi' => 1,
            'sira' => 5,
        ]);
    }

    public function test_edit_page_and_update_work_correctly(): void
    {
        $hizmet = Hizmet::create([
            'baslik' => 'Eski Başlık',
            'kisa_aciklama' => 'Eski açıklama',
            'ikon' => 'bi bi-wrench',
            'aktif_mi' => true,
            'sira' => 1,
        ]);

        $this->get(route('admin.hizmetler.edit', $hizmet))
            ->assertOk()
            ->assertSee('Eski Başlık');

        $response = $this->put(route('admin.hizmetler.update', $hizmet), [
            'baslik' => 'Güncel Başlık',
            'kisa_aciklama' => 'Güncel açıklama metni',
            'ikon' => 'bi bi-lightbulb',
            'sira' => 2,
        ]);

        $response->assertRedirect(route('admin.hizmetler.index'));

        $this->assertDatabaseHas('hizmetler', [
            'id' => $hizmet->id,
            'baslik' => 'Güncel Başlık',
            'kisa_aciklama' => 'Güncel açıklama metni',
            'ikon' => 'bi bi-lightbulb',
            'aktif_mi' => 0,
            'sira' => 2,
        ]);
    }

    public function test_destroy_deletes_a_hizmet(): void
    {
        $hizmet = Hizmet::create([
            'baslik' => 'Silinecek Hizmet',
            'kisa_aciklama' => 'Silinecek hizmet açıklaması',
            'ikon' => 'bi bi-trash',
            'aktif_mi' => true,
            'sira' => 10,
        ]);

        $response = $this->delete(route('admin.hizmetler.destroy', $hizmet));

        $response->assertRedirect(route('admin.hizmetler.index'));
        $this->assertDatabaseMissing('hizmetler', ['id' => $hizmet->id]);
    }
}
