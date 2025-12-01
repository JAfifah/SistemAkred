<?php
namespace Tests\Browser;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LogoutTest extends DuskTestCase
{
    /**
     * Uji proses login dan logout.
     */
    public function test_user_can_logout_successfully(): void
    {
        $this->browse(function (Browser $browser) {

            // Buka halaman login
            $browser->visit('/login')
                    ->pause(500)
                    ->assertSee('Member Sign In') // sesuai teks di halaman login
                    ->screenshot('logout-1-login-page');

            // Isi form login dan kirim
            $this->fillAndSubmitLogin($browser);

            // Tunggu redirect ke dashboard
            $browser->waitForLocation('/dashboard', 10)
                    ->assertPathIs('/dashboard')
                    ->screenshot('logout-2-dashboard');

            // Klik tombol atau link logout
            if ($browser->element('a[href*="logout"]')) {
                $browser->click('a[href*="logout"]');
            } elseif ($browser->element('button#logout')) {
                $browser->click('button#logout');
            } else {
                $browser->script('document.getElementById("logout-form").submit();');
            }

            // Pastikan kembali ke halaman login
            $browser->waitForLocation('/login', 10)
                    ->assertSee('Member Sign In') // teks yang benar di halaman login
                    ->screenshot('logout-3-after');
        });
    }

    /**
     * Fungsi bantu: isi dan submit form login.
     */
    private function fillAndSubmitLogin(Browser $ctx): void
    {
        // cari field username/email (disesuaikan ke name="login")
        $userSelectors = [
            'input[name="login"]',
            '#login',
            'input[placeholder*="username" i]',
            'input[placeholder*="email" i]',
        ];
        $foundUser = null;
        foreach ($userSelectors as $sel) {
            if ($ctx->element($sel)) { $foundUser = $sel; break; }
        }
        if (! $foundUser) {
            $ctx->screenshot('logout-err-no-user');
            self::fail('Field username/email tidak ditemukan.');
        }

        // cari field password
        $passSelectors = [
            'input[name="password"]',
            '#password',
            'input[placeholder*="password" i]',
        ];
        $foundPass = null;
        foreach ($passSelectors as $sel) {
            if ($ctx->element($sel)) { $foundPass = $sel; break; }
        }
        if (! $foundPass) {
            $ctx->screenshot('logout-err-no-pass');
            self::fail('Field password tidak ditemukan.');
        }

        // isi kredensial (ubah sesuai data admin di database)
        $ctx->type($foundUser, 'admin')
            ->type($foundPass, 'admin123')
            ->screenshot('logout-2-filled');

        // klik tombol submit (teks tombol “Log In”)
        if ($ctx->element('button[type="submit"]')) {
            $ctx->click('button[type="submit"]');
        } else {
            $ctx->keys($foundPass, '{enter}');
        }
    }
}
