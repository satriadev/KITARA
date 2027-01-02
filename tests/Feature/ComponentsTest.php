<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

function exampleErrors(): ViewErrorBag
{
    $bag = new ViewErrorBag;
    $bag->put('default', new MessageBag([
        'email' => ['Email wajib diisi.'],
    ]));

    return $bag;
}

it('renders a primary button and a link button', function () {
    $button = Blade::render('<x-ui.button variant="primary">Simpan</x-ui.button>');
    $link = Blade::render('<x-ui.button href="/lowongan" variant="secondary">Lowongan</x-ui.button>');

    expect($button)
        ->toContain('<button')
        ->toContain('bg-brand')
        ->toContain('Simpan')
        ->and($link)
        ->toContain('href="/lowongan"')
        ->toContain('Lowongan');
});

it('renders a danger ghost button with red text and white text on red hover', function () {
    $danger = Blade::render('<x-ui.button variant="danger-ghost">Tutup Lowongan</x-ui.button>');

    expect($danger)
        ->toContain('<button')
        ->toContain('text-danger')
        ->toContain('hover:bg-danger')
        ->toContain('hover:text-white');
});

it('renders disabled states without a navigable link', function () {
    $button = Blade::render('<x-ui.button disabled>Simpan</x-ui.button>');
    $link = Blade::render('<x-ui.button href="/lowongan" disabled>Lowongan</x-ui.button>');

    expect($button)->toContain('disabled')
        ->and($link)
        ->toContain('aria-disabled="true"')
        ->not->toContain('href="/lowongan"');
});

it('assigns live-region roles to alerts by variant', function () {
    $success = Blade::render('<x-ui.alert variant="success" title="Berhasil">Tersimpan.</x-ui.alert>');
    $danger = Blade::render('<x-ui.alert variant="danger" title="Gagal">Gagal.</x-ui.alert>');

    expect($success)->toContain('role="status"')
        ->and($danger)->toContain('role="alert"');
});

it('binds label, hint, and error to the input it wraps', function () {
    view()->share('errors', exampleErrors());

    $html = Blade::render(<<<'BLADE'
        <x-form.field name="email" label="Email (wajib)" hint="Kami tidak membagikan.">
            <x-ui.input name="email" type="email" />
        </x-form.field>
        BLADE);

    expect($html)
        ->toContain('for="email"')
        ->toContain('id="email-hint"')
        ->toContain('id="email-error"')
        ->toContain('aria-describedby="email-hint email-error"')
        ->toContain('aria-invalid="true"')
        ->toContain('Email wajib diisi.');
});

it('renders an error summary linking to the faulty control', function () {
    view()->share('errors', exampleErrors());

    $html = Blade::render('<x-form.errors />');

    expect($html)
        ->toContain('role="alert"')
        ->toContain('href="#email"')
        ->toContain('Email wajib diisi.');
});

it('renders modal dialog and speak button hooks', function () {
    $modal = Blade::render('<x-ui.modal id="demo" title="Judul" size="lg" full-height>Isi</x-ui.modal>');
    $speak = Blade::render('<x-a11y.speak-button text="Halo dunia" />');

    expect($modal)
        ->toContain('<dialog')
        ->toContain('m-auto')
        ->toContain('max-w-2xl')
        ->toContain('max-h-[calc(100dvh-2rem)]')
        ->toContain('aria-labelledby="demo-title"')
        ->toContain('class="h-full"')
        ->and($speak)
        ->toContain('data-speak-text="Halo dunia"')
        ->toContain('Bacakan');
});

it('prefixes checkbox group ids when one field is rendered in several groups', function () {
    $this->withoutVite();
    view()->share('errors', new ViewErrorBag);

    $html = Blade::render(<<<'BLADE'
        <x-ui.checkbox-group name="skills" id-prefix="skills-0" legend="Administrasi" :options="[1 => 'Excel']" />
        <x-ui.checkbox-group name="skills" id-prefix="skills-1" legend="Desain" :options="[2 => 'Grafis']" />
        BLADE);

    expect($html)
        ->toContain('id="skills-0"')
        ->toContain('id="skills-1"')
        ->toContain('id="skills-0-0"')
        ->toContain('id="skills-1-0"')
        ->toContain('name="skills[]"')
        ->and(substr_count($html, 'id="skills-0"'))->toBe(1);
});

it('renders an accessible admin table with scoped column headers', function () {
    $this->withoutVite();
    view()->share('errors', new ViewErrorBag);

    $html = Blade::render(<<<'BLADE'
        <x-ui.table caption="Jumlah pengguna" :columns="['Peran', 'Jumlah']">
            <tr><td>Pelamar</td><td>3</td></tr>
        </x-ui.table>
        BLADE);

    expect($html)
        ->toContain('<caption class="sr-only">Jumlah pengguna</caption>')
        ->toContain('<th scope="col"')
        ->toContain('Peran')
        ->toContain('<td>Pelamar</td>');
});

it('renders a GET filter bar as a search form', function () {
    $this->withoutVite();
    view()->share('errors', new ViewErrorBag);

    $html = Blade::render(<<<'BLADE'
        <x-form.filter-bar action="/admin/contoh" label="Cari lowongan" />
        BLADE);

    expect($html)
        ->toContain('role="search"')
        ->toContain('aria-label="Cari lowongan"')
        ->toContain('action="/admin/contoh"')
        ->toContain('Terapkan Filter');
});

it('renders the admin layout with labelled admin navigation', function () {
    $this->withoutVite();

    $html = Blade::render('<x-layout.admin title="Panel"><h1>Panel</h1></x-layout.admin>');

    expect($html)
        ->toContain('lang="id"')
        ->toContain('<title>Panel — KITARA</title>')
        ->toContain('href="#main-content"')
        ->toContain('<nav aria-label="Administrasi"')
        ->toContain('Panel Admin')
        ->toContain('<main id="main-content"');
});

it('renders an icon for each admin navigation link', function () {
    $html = Blade::render('<x-layout.admin-nav-links />');

    expect(substr_count($html, '<svg'))->toBe(5);
});

it('renders layout landmarks, language, skip link, and title', function () {
    $this->withoutVite();

    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    expect($html)
        ->toContain('lang="id"')
        ->toContain('<title>Beranda — KITARA</title>')
        ->toContain('href="#main-content"')
        ->toContain('<header')
        ->toContain('x-data="navbar"')
        ->toContain('@scroll.window.passive="updateScroll()"')
        ->toContain("scrolled ? 'border-line shadow-sm' : 'border-transparent'")
        ->toContain('<nav aria-label="Utama"')
        ->toContain('sticky top-0 z-40')
        ->toContain('<main id="main-content"')
        ->toContain('<footer')
        ->toContain('images/brand/logo-text-right.svg')
        ->toContain('images/brand/logo-text-right-white.svg')
        ->toContain('data-surface="brand"')
        ->toContain('aria-labelledby="footer-nav-explore"')
        ->toContain('aria-labelledby="footer-nav-account"')
        ->toContain('aria-labelledby="footer-nav-info"')
        ->toContain(route('about'))
        ->toContain(route('privacy'))
        ->toContain(route('terms'))
        ->toContain('KITARA tidak memproses dana');
});

it('renders role-aware account links inside the footer', function () {
    $this->withoutVite();

    $guest = Blade::render('<x-layout.footer />');
    expect($guest)
        ->toContain(route('login'))
        ->toContain(route('register'))
        ->not->toContain(route('profile.edit'));

    $this->actingAs(User::factory()->applicant()->create());
    $applicant = Blade::render('<x-layout.footer />');
    expect($applicant)
        ->toContain(route('profile.edit'))
        ->toContain(route('applications.index'))
        ->not->toContain(route('login'));

    $this->actingAs(User::factory()->employer()->create());
    $employer = Blade::render('<x-layout.footer />');
    expect($employer)
        ->toContain(route('profile.edit'))
        ->toContain(route('employer.jobs.index'));

    $this->actingAs(User::factory()->admin()->create());
    $admin = Blade::render('<x-layout.footer />');
    expect($admin)
        ->toContain(route('profile.edit'))
        ->toContain(route('admin.dashboard'));
});

it('marks the active accessibility choice with a blue background and white text', function () {
    $html = Blade::render('<x-a11y.panel />');

    expect($html)
        ->toContain('class="sr-only md:not-sr-only">Aksesibilitas</span>')
        ->toContain('fixed inset-x-4 top-16 z-50 mx-auto mt-2 max-w-80')
        ->toContain('md:absolute md:inset-x-auto md:right-4 md:top-auto md:w-80')
        ->toContain("'border-brand bg-brand text-on-brand': textSize === 'md'")
        ->toContain("'border-brand bg-brand text-on-brand': textSize === 'lg'")
        ->toContain("'border-brand bg-brand text-on-brand': textSize === 'xl'")
        ->toContain("'border-brand bg-brand text-on-brand': contrast === 'high'")
        ->toContain('class="min-h-11 flex-1 rounded-lg border px-2 font-bold"')
        ->not->toContain('border-line-strong bg-surface px-2');
});

it('renders the logout button in red with white text and an icon', function () {
    $html = Blade::render('<x-layout.logout-button />');

    expect($html)
        ->toContain('action="'.route('logout').'"')
        ->toContain('bg-danger')
        ->toContain('hover:bg-danger-hover')
        ->toContain('text-white')
        ->toContain('<svg')
        ->toContain('Keluar');
});

it('renders the guest navbar with feature, how-it-works, about, and login-only dropdown links', function () {
    $this->withoutVite();
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');
    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));
    $overflow = substr($html, (int) strpos($html, 'id="nav-overflow-menu"'));
    $overflow = substr($overflow, 0, (int) strpos($overflow, '</nav>'));

    expect($mainNav)
        ->toContain('>Fitur<')
        ->toContain('>Cara kerja<')
        ->toContain('>Tentang<')
        ->toContain('Lainnya')
        ->toContain(url('/#fitur'))
        ->toContain(url('/#cara-kerja'))
        ->toContain(route('about'))
        ->not->toContain('Lowongan Saya')
        ->not->toContain('Panel Admin')
        ->and(strpos($mainNav, 'Cara kerja'))->toBeLessThan(strpos($mainNav, 'Fitur'))
        ->and(strpos($mainNav, 'Fitur'))->toBeLessThan(strpos($mainNav, 'Tentang'))
        ->and(strpos($mainNav, 'Tentang'))->toBeLessThan(strpos($mainNav, 'Lainnya'))
        ->and($overflow)
        ->toContain('>Lowongan<')
        ->toContain('>Acara<')
        ->toContain('>Komunitas<')
        ->toContain('>Pelatihan<')
        ->toContain('>Bahasa Isyarat<')
        ->toContain('href="'.route('login').'"')
        ->and(substr_count($overflow, '<svg'))->toBe(5)
        ->and(substr_count($overflow, 'href="'.route('login').'"'))->toBe(5)
        ->and($html)
        ->toContain('bg-brand px-3 font-bold text-on-brand')
        ->toContain('hover:bg-brand-hover')
        ->toContain('href="'.route('login').'"')
        ->and(strpos($html, 'Aksesibilitas'))->toBeLessThan(strpos($html, 'bg-brand px-3'));

    $mobile = Blade::render('<x-layout.nav-links mode="mobile" />');
    expect(substr_count($mobile, '<svg'))->toBe(9)
        ->and($mobile)
        ->toContain('Fitur')
        ->toContain('Cara kerja')
        ->toContain('Tentang')
        ->toContain('Lainnya')
        ->toContain('Lowongan')
        ->toContain('Bahasa Isyarat')
        ->toContain('Masuk')
        ->not->toContain('Daftar')
        ->not->toContain('Profil')
        ->not->toContain('Keluar');

    $this->get(route('jobs.index'))->assertRedirect(route('login'));
    $this->get(route('trainings.index'))->assertRedirect(route('login'));
    $this->get(route('sign-lessons.index'))->assertRedirect(route('login'));
    $this->get(route('events.index'))->assertRedirect(route('login'));
    $this->get(route('community.index'))->assertRedirect(route('login'));
});

it('renders the applicant navbar with three primary links and the rest in an icon dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->applicant()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');
    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));
    $overflow = substr($html, (int) strpos($html, 'id="nav-overflow-menu"'));
    $overflow = substr($overflow, 0, (int) strpos($overflow, '</nav>'));

    expect($mainNav)
        ->toContain('>Lowongan<')
        ->toContain('>Acara<')
        ->toContain('>Komunitas<')
        ->toContain('Lainnya')
        ->not->toContain('Lowongan Saya')
        ->not->toContain('Panel Admin')
        ->and(strpos($mainNav, 'Lowongan'))->toBeLessThan(strpos($mainNav, 'Acara'))
        ->and(strpos($mainNav, 'Acara'))->toBeLessThan(strpos($mainNav, 'Komunitas'))
        ->and(strpos($mainNav, 'Komunitas'))->toBeLessThan(strpos($mainNav, 'Lainnya'))
        ->and($overflow)
        ->toContain('>Lamaran Saya<')
        ->toContain('>Pelatihan<')
        ->toContain('>Bahasa Isyarat<')
        ->toContain(route('applications.index'))
        ->and(substr_count($overflow, '<svg'))->toBe(3)
        ->and($html)
        ->toContain('id="account-menu"')
        ->toContain('aria-label="Menu pengaturan akun"')
        ->and(strpos($html, 'aria-controls="accessibility-panel-region"'))
        ->toBeLessThan(strpos($html, 'aria-controls="account-menu"'));

    $mobile = Blade::render('<x-layout.nav-links mode="mobile" />');
    expect(substr_count($mobile, '<svg'))->toBe(8)
        ->and($mobile)
        ->toContain('Lowongan')
        ->toContain('Acara')
        ->toContain('Komunitas')
        ->toContain('Lamaran Saya')
        ->toContain('Pelatihan')
        ->toContain('Bahasa Isyarat')
        ->toContain('Profil')
        ->toContain('Keluar')
        ->not->toContain('Beranda');
});

it('renders the volunteer navbar with events, community, learning, and the rest in a dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->general()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));
    $overflow = substr($html, (int) strpos($html, 'id="nav-overflow-menu"'));
    $overflow = substr($overflow, 0, (int) strpos($overflow, '</nav>'));

    expect($mainNav)
        ->toContain('>Acara<')
        ->toContain('>Komunitas<')
        ->toContain('>Belajar<')
        ->toContain('Lainnya')
        ->not->toContain('Panel Admin')
        ->and(strpos($mainNav, '>Acara<'))->toBeLessThan(strpos($mainNav, '>Komunitas<'))
        ->and(strpos($mainNav, '>Komunitas<'))->toBeLessThan(strpos($mainNav, '>Belajar<'))
        ->and(strpos($mainNav, '>Belajar<'))->toBeLessThan(strpos($mainNav, 'Lainnya'))
        ->and($overflow)
        ->toContain('>Acara Saya<')
        ->toContain('>Bahasa Isyarat<')
        ->not->toContain('>Pelatihan<')
        ->and(substr_count($overflow, '<svg'))->toBe(2);

    $accountMenu = substr($html, (int) strpos($html, 'id="account-menu"'));
    $accountMenu = substr($accountMenu, 0, (int) strpos($accountMenu, '</nav>'));

    expect($html)
        ->toContain('aria-label="Menu pengaturan akun"')
        ->and(strpos($html, 'aria-controls="accessibility-panel-region"'))
        ->toBeLessThan(strpos($html, 'aria-controls="account-menu"'))
        ->and($accountMenu)
        ->toContain('Profil')
        ->toContain('Keluar')
        ->and(substr_count($accountMenu, '<svg'))->toBe(2);

    $mobile = Blade::render('<x-layout.nav-links mode="mobile" />');
    expect(substr_count($mobile, '<svg'))->toBe(7)
        ->and($mobile)
        ->toContain('Acara')
        ->toContain('Komunitas')
        ->toContain('Belajar')
        ->toContain('Acara Saya')
        ->toContain('Bahasa Isyarat')
        ->toContain('Profil')
        ->toContain('Keluar');
});

it('renders the employer navbar with lowongan saya, community, events, and lihat lebih banyak', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->employer()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));
    $overflow = substr($html, (int) strpos($html, 'id="nav-overflow-menu"'));
    $overflow = substr($overflow, 0, (int) strpos($overflow, '</nav>'));

    expect($mainNav)
        ->toContain('>Lowongan Saya<')
        ->toContain('>Komunitas<')
        ->toContain('>Acara<')
        ->toContain('Lihat lebih banyak')
        ->and(strpos($mainNav, 'Lowongan Saya'))->toBeLessThan(strpos($mainNav, 'Komunitas'))
        ->and(strpos($mainNav, 'Komunitas'))->toBeLessThan(strpos($mainNav, 'Acara'))
        ->and(strpos($mainNav, 'Acara'))->toBeLessThan(strpos($mainNav, 'Lihat lebih banyak'))
        ->and($overflow)
        ->toContain('>Lowongan<')
        ->toContain('>Pelatihan<')
        ->toContain('>Bahasa Isyarat<')
        ->and(substr_count($overflow, '<svg'))->toBe(3);

    $accountMenu = substr($html, (int) strpos($html, 'id="account-menu"'));
    $accountMenu = substr($accountMenu, 0, (int) strpos($accountMenu, '</nav>'));

    expect($html)
        ->toContain('aria-label="Menu pengaturan akun"')
        ->and($accountMenu)
        ->toContain('Profil')
        ->toContain('Keluar')
        ->and(strpos($accountMenu, 'Profil'))->toBeLessThan(strpos($accountMenu, 'Keluar'));

    $mobile = Blade::render('<x-layout.nav-links mode="mobile" />');
    expect($mobile)
        ->toContain('Lowongan Saya')
        ->toContain('Profil')
        ->toContain('Keluar');
});

it('renders the admin navbar with panel admin, community, events, and the rest in a dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->admin()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));
    $overflow = substr($html, (int) strpos($html, 'id="nav-overflow-menu"'));
    $overflow = substr($overflow, 0, (int) strpos($overflow, '</nav>'));

    expect($mainNav)
        ->toContain('>Panel Admin<')
        ->toContain('>Komunitas<')
        ->toContain('>Acara<')
        ->toContain('Lainnya')
        ->not->toContain('>Admin<')
        ->not->toContain('Profil')
        ->not->toContain('Keluar')
        ->not->toContain('Lowongan Saya')
        ->and(strpos($mainNav, 'Panel Admin'))->toBeLessThan(strpos($mainNav, 'Komunitas'))
        ->and(strpos($mainNav, 'Komunitas'))->toBeLessThan(strpos($mainNav, 'Acara'))
        ->and(strpos($mainNav, 'Acara'))->toBeLessThan(strpos($mainNav, 'Lainnya'))
        ->and($overflow)
        ->toContain('>Lowongan<')
        ->toContain('>Pelatihan<')
        ->toContain('>Bahasa Isyarat<')
        ->and(substr_count($overflow, '<svg'))->toBe(3);

    $accountMenu = substr($html, (int) strpos($html, 'id="account-menu"'));
    $accountMenu = substr($accountMenu, 0, (int) strpos($accountMenu, '</nav>'));

    expect($html)
        ->toContain('aria-label="Menu pengaturan akun"')
        ->toContain('aria-controls="account-menu"')
        ->and($accountMenu)
        ->toContain('Profil')
        ->toContain('Keluar')
        ->and(strpos($accountMenu, 'Profil'))->toBeLessThan(strpos($accountMenu, 'Keluar'));

    $mobile = Blade::render('<x-layout.nav-links mode="mobile" />');
    expect($mobile)
        ->toContain('Panel Admin')
        ->toContain('Profil')
        ->toContain('Keluar');
});

it('puts the OTP verification link in the dropdown for unverified users', function () {
    $this->actingAs(User::factory()->applicant()->unverified()->create());

    $mobile = Blade::render('<x-layout.nav-links mode="mobile" />');

    expect($mobile)
        ->toContain('Verifikasi OTP')
        ->toContain(route('otp.notice'));
});

it('styles nav links with an orange underline when active and a blue underline on hover', function () {
    $active = Blade::render('<x-layout.nav-link href="/contoh" :active="true">Contoh</x-layout.nav-link>');
    $inactive = Blade::render('<x-layout.nav-link href="/lain">Lain</x-layout.nav-link>');

    expect($active)
        ->toContain('aria-current="page"')
        ->toContain('text-brand')
        ->toContain('underline')
        ->toContain('decoration-orange-500')
        ->toContain('hover:decoration-brand')
        ->and($inactive)
        ->not->toContain('aria-current="page"')
        ->not->toContain('decoration-orange-500')
        ->toContain('hover:underline')
        ->toContain('hover:decoration-brand')
        ->toContain('hover:decoration-2');
});
