<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ProfileTest extends DuskTestCase
{
    public function testUserCanAccessProfilePage()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('login', 'admin@gmail.com')
                ->type('password', 'admin123')
                ->press('Log In')
                ->waitForLocation('/dashboard', 10)
                ->assertPathIs('/dashboard')
                ->screenshot('profile-1-dashboard')

                // Klik dropdown profil
                ->click('.header-profile2 .nav-link')  
                ->pause(500)        
                ->clickLink('Profile')
                ->waitForLocation('/profile', 10)
                ->assertPathIs('/profile')

                // Verifikasi teks dan elemen halaman profil
                ->waitForText('Account Information', 10)
                ->assertSee('Account Information')
                ->assertSee('Full Name')
                ->assertSee('Administrator')
                ->assertSee('admin@gmail.com')

                // Verifikasi tombol ganti foto
                ->assertPresent('#profile_photo')         
                ->assertPresent('.camera-icon')            

                // Verifikasi link Back to Dashboard
                ->assertSee('Back to Dashboard')
                ->clickLink('Back to Dashboard')
                ->waitForLocation('/dashboard', 10)
                ->assertPathIs('/dashboard')
                ->screenshot('profile-3-back-to-dashboard');
        });
    }
}
