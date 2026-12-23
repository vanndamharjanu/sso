<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_guest_to_login_and_login_renders(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke SSO')
            ->assertSee('Username (NIP)')
            ->assertSee('Masuk dengan Google');

        $this->get('/syarat-layanan')->assertOk()->assertSee('Syarat Layanan SSO UIN SAIZU');
        $this->get('/kebijakan-privasi')->assertOk()->assertSee('Kebijakan Privasi SSO UIN SAIZU');
        $this->get('/halaman-tidak-ada-xyz')->assertStatus(404)->assertSee('Halaman Ini Lagi Cuti');
    }
}
