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
        ->toContain('<nav aria-label="Utama"')
        ->toContain('sticky top-0 z-40')
        ->toContain('<main id="main-content"')
        ->toContain('<footer')
        ->toContain('images/brand/logo_txt_right.svg')
        ->toContain('images/brand/logo_txt_right_white.svg')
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

it('renders an icon on every mobile nav link', function () {
    $this->actingAs(User::factory()->applicant()->create());

    $mobile = Blade::render('<x-layout.nav-links :mobile="true" />');
    $desktop = Blade::render('<x-layout.nav-links />');

    expect(substr_count($mobile, '<svg'))->toBeGreaterThanOrEqual(9)
        ->and($mobile)
        ->toContain('>Beranda<')
        ->toContain('Komunitas')
        ->toContain('Lamaran Saya')
        ->toContain('Bahasa Isyarat')
        ->toContain('Profil')
        ->toContain('Keluar')
        ->and(substr_count($desktop, '<svg'))->toBeLessThan(substr_count($mobile, '<svg'));
});

it('renders the applicant navbar with primary links and a more dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->applicant()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    expect($html)
        ->toContain('Lihat lebih banyak')
        ->toContain('id="nav-more-menu"')
        ->toContain('x-data="navDropdown"')
        ->toContain(route('events.index'))
        ->toContain(route('jobs.index'))
        ->toContain(route('trainings.index'))
        ->toContain(route('applications.index'))
        ->toContain('Bahasa Isyarat')
        ->toContain('hidden md:block')
        ->and(strpos($html, '>Beranda<'))->toBeLessThan(strpos($html, '>Acara<'))
        ->and(strpos($html, '>Acara<'))->toBeLessThan(strpos($html, '>Lowongan<'))
        ->and(strpos($html, '>Lowongan<'))->toBeLessThan(strpos($html, 'x-data="navDropdown"'))
        ->and(strpos($html, 'x-data="navDropdown"'))->toBeLessThan(strpos($html, 'Pelatihan'));

    $moreMenu = substr($html, (int) strpos($html, 'id="nav-more-menu"'));
    $moreMenu = substr($moreMenu, 0, (int) strpos($moreMenu, '</nav>'));
    expect($moreMenu)
        ->not->toContain('>Beranda<')
        ->toContain('Komunitas')
        ->toContain('Pelatihan')
        ->toContain('Profil')
        ->and(strpos($moreMenu, 'Lamaran Saya'))->toBeLessThan(strpos($moreMenu, 'Pelatihan'))
        ->and(strpos($moreMenu, 'Pelatihan'))->toBeLessThan(strpos($moreMenu, 'Bahasa Isyarat'))
        ->and(strpos($moreMenu, 'Pelatihan'))->toBeLessThan(strpos($moreMenu, 'Profil'));

    $this->actingAs(User::factory()->general()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    expect($html)
        ->not->toContain('Lihat lebih banyak')
        ->not->toContain('id="nav-more-menu"');
});

it('renders the general navbar with four primary links and an account settings dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->general()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));

    expect($mainNav)
        ->toContain('>Beranda<')
        ->toContain('>Komunitas<')
        ->toContain('>Acara<')
        ->toContain('>Bahasa Isyarat<')
        ->not->toContain('Profil')
        ->not->toContain('Keluar')
        ->not->toContain('Styleguide')
        ->not->toContain('Verifikasi OTP')
        ->and(strpos($mainNav, '>Beranda<'))->toBeLessThan(strpos($mainNav, '>Komunitas<'))
        ->and(strpos($mainNav, '>Komunitas<'))->toBeLessThan(strpos($mainNav, '>Acara<'))
        ->and(strpos($mainNav, '>Acara<'))->toBeLessThan(strpos($mainNav, '>Bahasa Isyarat<'));

    $accountMenu = substr($html, (int) strpos($html, 'id="account-menu"'));
    $accountMenu = substr($accountMenu, 0, (int) strpos($accountMenu, '</nav>'));

    expect($html)
        ->toContain('aria-label="Menu pengaturan akun"')
        ->and(strpos($html, 'aria-label="Menu pengaturan akun"'))->toBeLessThan(strpos($html, 'aria-controls="accessibility-panel-region"'))
        ->and($accountMenu)
        ->toContain('Profil')
        ->toContain('Keluar')
        ->not->toContain('Styleguide')
        ->and(strpos($accountMenu, 'Profil'))->toBeLessThan(strpos($accountMenu, 'Keluar'));
});

it('renders the employer navbar with profile and logout in the account settings dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->employer()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));

    expect($mainNav)
        ->toContain('>Beranda<')
        ->toContain('>Komunitas<')
        ->toContain('>Acara<')
        ->toContain('Lowongan Saya')
        ->not->toContain('Profil')
        ->not->toContain('Keluar');

    $accountMenu = substr($html, (int) strpos($html, 'id="account-menu"'));
    $accountMenu = substr($accountMenu, 0, (int) strpos($accountMenu, '</nav>'));

    expect($html)
        ->toContain('aria-label="Menu pengaturan akun"')
        ->toContain('aria-controls="account-menu"')
        ->and($accountMenu)
        ->toContain('Profil')
        ->toContain('Keluar')
        ->not->toContain('Styleguide')
        ->and(strpos($accountMenu, 'Profil'))->toBeLessThan(strpos($accountMenu, 'Keluar'));

    $mobile = Blade::render('<x-layout.nav-links :mobile="true" />');
    expect($mobile)
        ->toContain('Lowongan Saya')
        ->toContain('Profil')
        ->toContain('Keluar');
});

it('renders the admin navbar with panel admin link and profile and logout in the settings dropdown', function () {
    $this->withoutVite();

    $this->actingAs(User::factory()->admin()->create());
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    $mainNav = substr($html, (int) strpos($html, '<nav aria-label="Utama"'));
    $mainNav = substr($mainNav, 0, (int) strpos($mainNav, '</nav>'));

    expect($mainNav)
        ->toContain('>Panel Admin<')
        ->not->toContain('>Admin<')
        ->not->toContain('Profil')
        ->not->toContain('Keluar')
        ->not->toContain('Lowongan Saya');

    $accountMenu = substr($html, (int) strpos($html, 'id="account-menu"'));
    $accountMenu = substr($accountMenu, 0, (int) strpos($accountMenu, '</nav>'));

    expect($html)
        ->toContain('aria-label="Menu pengaturan akun"')
        ->toContain('aria-controls="account-menu"')
        ->and($accountMenu)
        ->toContain('Profil')
        ->toContain('Keluar')
        ->not->toContain('Styleguide')
        ->and(strpos($accountMenu, 'Profil'))->toBeLessThan(strpos($accountMenu, 'Keluar'));

    $mobile = Blade::render('<x-layout.nav-links :mobile="true" />');
    expect($mobile)
        ->toContain('Panel Admin')
        ->toContain('Profil')
        ->toContain('Keluar');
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

it('renders the guest navbar like the applicant navbar with a login button by accessibility', function () {
    $this->withoutVite();
    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    expect($html)
        ->toContain('Lihat lebih banyak')
        ->toContain('id="nav-more-menu"')
        ->toContain('bg-brand px-3 font-bold text-on-brand')
        ->toContain('hover:bg-brand-hover')
        ->toContain('href="'.route('login').'"')
        ->and(strpos($html, '>Beranda<'))->toBeLessThan(strpos($html, '>Acara<'))
        ->and(strpos($html, '>Acara<'))->toBeLessThan(strpos($html, '>Lowongan<'))
        ->and(strpos($html, '>Lowongan<'))->toBeLessThan(strpos($html, 'x-data="navDropdown"'))
        ->and(strpos($html, 'x-data="navDropdown"'))->toBeLessThan(strpos($html, 'Lihat lebih banyak'))
        ->and(strpos($html, 'Lihat lebih banyak'))->toBeLessThan(strpos($html, 'id="nav-more-menu"'))
        ->and(strpos($html, 'x-data="navDropdown"'))->toBeLessThan(strpos($html, 'Pelatihan'))
        ->and(strpos($html, 'Aksesibilitas'))->toBeLessThan(strpos($html, 'bg-brand px-3'));

    $moreMenu = substr($html, (int) strpos($html, 'id="nav-more-menu"'));
    $moreMenu = substr($moreMenu, 0, (int) strpos($moreMenu, '</nav>'));
    expect($moreMenu)
        ->toContain('Komunitas')
        ->toContain('Lamaran Saya')
        ->toContain('Pelatihan')
        ->toContain('Bahasa Isyarat')
        ->not->toContain('Masuk')
        ->not->toContain('Daftar')
        ->not->toContain('Styleguide')
        ->not->toContain('Profil')
        ->not->toContain('Verifikasi OTP')
        ->and(strpos($moreMenu, 'Lamaran Saya'))->toBeLessThan(strpos($moreMenu, 'Pelatihan'))
        ->and(strpos($moreMenu, 'Pelatihan'))->toBeLessThan(strpos($moreMenu, 'Bahasa Isyarat'))
        ->and(substr_count($moreMenu, '<svg'))->toBeGreaterThanOrEqual(4);

    $mobile = Blade::render('<x-layout.nav-links :mobile="true" />');
    expect(substr_count($mobile, '<svg'))->toBeGreaterThanOrEqual(8)
        ->and($mobile)
        ->toContain('Komunitas')
        ->toContain('Lowongan')
        ->toContain('Pelatihan')
        ->toContain('Masuk')
        ->not->toContain('Daftar')
        ->not->toContain('Profil')
        ->not->toContain('Keluar');

    $this->get(route('jobs.index'))->assertRedirect(route('login'));
    $this->get(route('trainings.index'))->assertRedirect(route('login'));
    $this->get(route('events.index'))->assertRedirect(route('login'));
    $this->get(route('community.index'))->assertRedirect(route('login'));
});
