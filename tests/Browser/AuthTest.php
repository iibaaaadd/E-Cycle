<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class AuthTest extends DuskTestCase
{
    /**
     * Test login functionality.
     *
     * @return void
     */
    public function testLogin()
    {
        $user = User::factory()->create(); // Membuat user menggunakan factory

        $this->browse(function (Browser $browser) {
            $browser->visit('http://localhost:8000/login') // Sesuaikan dengan URL yang benar
                    ->type('email', 'admin@example.com')
                    ->type('password', 'password')
                    ->press('Log in') // Pastikan label tombol sesuai, "Log in"
                    ->assertSee('Dashboard');
        });        
    }
}
