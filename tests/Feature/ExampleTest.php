<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        // Halaman utama mengarahkan pengunjung ke halaman login
        $response = $this->get('/');

        $response->assertRedirect('/perpus/login');

        // Pastikan halaman login dapat dibuka
        $loginResponse = $this->get('/perpus/login');

        $loginResponse->assertStatus(200);
    }
}
