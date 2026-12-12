<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProyekMandiriTest extends TestCase
{
    use RefreshDatabase;

    /**
     * PENGUJIAN 1: POSITIVE TEST
     */
    public function test_halaman_utama_dan_login_berhasil_diakses(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/perpus/login');

        $loginResponse = $this->get('/perpus/login');

        $loginResponse->assertStatus(200);
    }

    /**
     * PENGUJIAN 2: ERROR HANDLING
     */
    public function test_data_buku_tidak_valid_ditolak(): void
    {
        $response = $this->postJson('/api/buku', [
            'kode_buku' => '',
            'judul_buku' => '',
            'penulis' => '',
            'stok' => -10,
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'kode_buku',
            'judul_buku',
            'penulis',
            'stok',
        ]);
    }

    /**
     * PENGUJIAN 3: NEGATIVE TEST
     */
    public function test_buku_yang_tidak_ditemukan_menghasilkan_404(): void
    {
        $response = $this->getJson('/api/buku/999999');

        $response->assertStatus(404);
    }
}
