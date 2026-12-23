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
    }
}
