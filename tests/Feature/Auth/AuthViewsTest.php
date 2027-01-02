<?php

declare(strict_types=1);

use App\Models\User;

it('renders static policy and terms views', function () {
    $this->get(route('about'))->assertOk()->assertSee('Tentang KITARA');
    $this->get(route('privacy'))->assertOk()->assertSee('Kebijakan Privasi')->assertSee('Undang-Undang RI Nomor 27 Tahun 2022');
    $this->get(route('terms'))->assertOk()->assertSee('Syarat & Ketentuan');
});

it('renders the registration page with accessible landmarks and form labels', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('<h1', false)
        ->assertSee('Daftar Akun')
        ->assertSee('<span class="text-brand">KITARA</span>', false)
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="role"', false)
        ->assertSee('name="disability_type"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('placeholder="Nama lengkap"', false)
        ->assertSee('placeholder="nama@contoh.id"', false)
        ->assertSee('placeholder="Minimal 8 karakter"', false)
        ->assertSee('placeholder="Ulangi kata sandi"', false)
        ->assertSee('x-data="passwordToggle"', false)
        ->assertSee('Tampilkan kata sandi', false)
        ->assertSee('logo-text-right-white.svg', false)
        ->assertSee('images/view/register.webp', false)
        ->assertSee('Mulai perjalanan menuju dunia yang setara')
        ->assertSee('Sudah punya akun? Masuk')
        ->assertDontSee('value="admin"', false);
});

it('shows accessible error summary when registration validation fails', function () {
    $response = $this->from(route('register'))
        ->followingRedirects()
        ->post(route('register.store'), []);

    $response->assertOk()
        ->assertSee('role="alert"', false)
        ->assertSee('Perbaiki kesalahan berikut:')
        ->assertSee('Nama wajib diisi.');
});

it('renders the login page and shows accessible error summary on bad credentials', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('<h1', false)
        ->assertSee('Masuk ke')
        ->assertSee('<span class="text-brand">KITARA</span>', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('placeholder="Masukkan kata sandi"', false)
        ->assertSee('x-data="passwordToggle"', false)
        ->assertSee('Tampilkan kata sandi', false)
        ->assertSee('Lanjutkan perjalanan menuju dunia yang setara')
        ->assertSee('logo-text-right-white.svg', false)
        ->assertSee('images/view/login.webp', false)
        ->assertSee('Belum punya akun? Daftar');

    $this->from(route('login'))
        ->followingRedirects()
        ->post(route('login.store'), [
            'email' => 'tidak-ada@kitara.test',
            'password' => 'salah',
        ])
        ->assertOk()
        ->assertSee('role="alert"', false)
        ->assertSee('aria-invalid="true"', false)
        ->assertSee('Email atau kata sandi tidak sesuai.');
});

it('renders the otp verification page for authenticated unverified users', function () {
    $user = User::factory()->unverified()->create(['email' => 'pelamar@kitara.test']);
    app()->detectEnvironment(fn (): string => 'local');

    $this->actingAs($user)
        ->get(route('otp.notice'))
        ->assertOk()
        ->assertSee('<h1', false)
        ->assertSee('Verifikasi kode OTP')
        ->assertSee('pelamar@kitara.test')
        ->assertSee('Kode verifikasi dapat dilihat di')
        ->assertSee('storage/logs/laravel.log', false)
        ->assertSee(route('otp.verify'), false)
        ->assertSee(route('otp.resend'), false);
});

it('redirects guests away from the otp verification page', function () {
    $this->get(route('otp.notice'))
        ->assertRedirect(route('login'));
});
