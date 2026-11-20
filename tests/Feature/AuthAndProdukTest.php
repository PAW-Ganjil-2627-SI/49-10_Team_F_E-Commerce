<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndProdukTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_login_and_register(): void
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('katalog'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
        ]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'jane@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('katalog'));
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_katalog_and_product_crud(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/katalog')->assertStatus(200);

        $response = $this->actingAs($user)->post('/produk', [
            'nama_produk' => 'Baju Keren',
            'harga' => 150000,
            'deskripsi' => 'Bahan katun premium',
            'merek' => 'BrandX',
            'warna' => 'Hitam',
            'ukuran' => 'L',
            'berat' => 250,
        ]);

        $response->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Baju Keren',
        ]);

        $produk = Produk::first();
        $this->actingAs($user)->get('/produk/'.$produk->id)->assertStatus(200);

        $updateResponse = $this->actingAs($user)->put('/produk/'.$produk->id, [
            'nama_produk' => 'Baju Keren Updated',
            'harga' => 175000,
            'deskripsi' => 'Bahan katun premium update',
            'merek' => 'BrandX',
            'warna' => 'Hitam',
            'ukuran' => 'XL',
            'berat' => 300,
        ]);

        $updateResponse->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Baju Keren Updated',
            'ukuran' => 'XL',
        ]);

        $deleteResponse = $this->actingAs($user)->delete('/produk/'.$produk->id);
        $deleteResponse->assertRedirect(route('produk.index'));
        $this->assertDatabaseMissing('produk', [
            'id' => $produk->id,
        ]);
    }
}
