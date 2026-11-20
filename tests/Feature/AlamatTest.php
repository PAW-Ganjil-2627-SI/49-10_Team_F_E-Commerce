<?php

namespace Tests\Feature;

use App\Models\Alamat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlamatTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/alamat');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_alamat_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/alamat');

        $response->assertStatus(200);
        $response->assertSee('Alamat Pengiriman');
    }

    public function test_user_can_create_and_delete_alamat(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/alamat/simpan', [
            'label' => 'Rumah',
            'nama_penerima' => 'Budi',
            'no_hp' => '08123456789',
            'alamat_lengkap' => 'Jl. Mawar No. 10',
            'kota' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'kode_pos' => '40287',
            'is_utama' => '1',
        ]);

        $response->assertRedirect('/alamat');
        $this->assertDatabaseHas('alamat', [
            'label' => 'Rumah',
            'nama_penerima' => 'Budi',
            'is_utama' => 1,
        ]);

        $alamat = Alamat::first();
        $deleteResponse = $this->actingAs($user)->get('/alamat/hapus/'.$alamat->id);
        $deleteResponse->assertRedirect('/alamat');

        $this->assertDatabaseMissing('alamat', [
            'id' => $alamat->id,
        ]);
    }
}
