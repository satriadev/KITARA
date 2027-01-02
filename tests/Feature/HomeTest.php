<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

it('renders the guest home with hero copy, illustration, and auth links', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Kerja Sesuai ')
        ->assertSee('Keahlian,')
        ->assertSee('Menembus Keterbatasan')
        ->assertSee('KITARA mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang saling membangun menjunjung kesetaraan.')
        ->assertSee('src="'.asset('images/view/welcome/hero.webp').'"', false)
        ->assertSee('fetchpriority="high"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('href="'.route('jobs.index').'"', false);
});

it('shows role-specific hero actions for signed-in users', function (string $role, string $routeName, string $label) {
    $user = User::factory()->{$role}()->create();

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertSee('href="'.route($routeName).'"', false)
        ->assertSee($label);
})->with([
    'applicant' => ['applicant', 'jobs.index', 'Cari Lowongan'],
    'general' => ['general', 'events.create', 'Buat Acara'],
    'employer' => ['employer', 'employer.jobs.create', 'Pasang Lowongan'],
    'admin' => ['admin', 'admin.dashboard', 'Panel Admin'],
]);

it('has exactly one h1, a main landmark, and all home sections', function () {
    $html = (string) $this->get('/')->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<main id="main-content"');

    foreach (['hero', 'masalah', 'cara-kerja', 'fitur', 'aksesibilitas', 'peran', 'kepercayaan', 'mulai'] as $sectionId) {
        expect($html)->toContain('id="'.$sectionId.'"');
    }
});

it('renders the problem section with context and stats', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Mengapa KITARA ada')
        ->assertSee('Banyak penyandang disabilitas punya keahlian, tetapi proses rekrutmen dan informasi kerja belum dirancang untuk akses yang setara.')
        ->assertSee('±17 juta')
        ->assertSee('±45%')
        ->assertSee('944');
});

it('renders the how-it-works steps with their illustrations', function () {
    $response = $this->get('/')->assertOk();

    $response->assertSee('Tiga langkah menuju pekerjaan yang cocok')
        ->assertSee('Setiap langkah menyiapkan Anda ke langkah berikutnya, dari mengisi keahlian sampai memantau lamaran.');

    expect(substr_count((string) $response->getContent(), '<figure'))->toBeGreaterThanOrEqual(3);

    foreach (__('home.steps.items') as $step) {
        expect(is_file(public_path($step['image'])))->toBeTrue()
            ->and($step['image_width'])->toBeInt()->toBeGreaterThan(0)
            ->and($step['image_height'])->toBeInt()->toBeGreaterThan(0);

        $response->assertSee($step['title'])
            ->assertSee($step['description'])
            ->assertSee('src="'.asset($step['image']).'"', false)
            ->assertSee('alt="'.$step['image_alt'].'"', false)
            ->assertSee('loading="lazy"', false);
    }
});

it('renders the problem section on a brand surface without rule lines', function () {
    $html = (string) $this->get('/')->assertOk()->getContent();

    expect($html)->toMatch('/<section[^>]*id="masalah"[^>]*data-surface="brand"[^>]*class="bg-brand text-on-brand"/s')
        ->and($html)->toContain('±17 juta')
        ->and($html)->not->toContain('KITARA menutup celah itu');
});

it('does not query the database for guests', function () {
    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get('/')->assertOk();

    expect(DB::getQueryLog())->toBeEmpty();
    DB::disableQueryLog();
});

it('renders four feature cards that open illustrated detail dialogs', function () {
    $response = $this->get('/')->assertOk();
    $html = (string) $response->getContent();
    $features = config('showcase.features');

    expect($features)->toHaveCount(4)
        ->and(array_column($features, 'key'))->toBe(['jobs', 'training', 'community', 'events'])
        ->and(substr_count($html, 'aria-haspopup="dialog"'))->toBe(4);

    $response->assertSee('Empat fitur utama KITARA. Pilih kartu untuk melihat ilustrasi dan penjelasannya.');

    foreach ($features as $feature) {
        $item = __('home.features.items.'.$feature['key']);
        $dialogId = 'fitur-'.$feature['key'];

        expect(is_file(public_path($item['image'])))->toBeTrue()
            ->and($item['image_width'])->toBeInt()->toBeGreaterThan(0)
            ->and($item['image_height'])->toBeInt()->toBeGreaterThan(0)
            ->and(Route::has($feature['route']))->toBeTrue();

        $response->assertSee('id="'.$dialogId.'"', false)
            ->assertSee('aria-labelledby="'.$dialogId.'-title"', false)
            ->assertSee($item['title'])
            ->assertSee($item['description'])
            ->assertSee($item['detail'])
            ->assertSee('src="'.asset($item['image']).'"', false)
            ->assertSee('alt="'.$item['image_alt'].'"', false)
            ->assertSee('href="'.route($feature['route']).'"', false)
            ->assertSee($item['cta']);

        if (isset($feature['secondary_route'])) {
            expect(Route::has($feature['secondary_route']))->toBeTrue();
            $response->assertSee('href="'.route($feature['secondary_route']).'"', false)
                ->assertSee($item['cta_secondary']);
        }
    }
});

it('exposes accessibility controls and speech demo on the home page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('x-data="a11yQuick"', false)
        ->assertSee('Ukuran teks')
        ->assertSee('Kontras tinggi')
        ->assertSee('Sangat besar')
        ->assertSee('data-speak-target="home-sample-text"', false)
        ->assertSee('Bacakan');
});

it('renders role cards with icons and points without register buttons', function () {
    $html = (string) $this->get('/')->assertOk()->getContent();

    preg_match('/<section[^>]*id="peran"[^>]*>.*?<\/section>/s', $html, $matches);
    $section = $matches[0] ?? '';

    expect($section)->not->toBe('')
        ->toContain('Untuk siapa KITARA?')
        ->toContain(__('home.roles.intro'))
        ->not->toContain('href="'.route('register').'"');

    foreach (__('home.roles.items') as $role) {
        expect($section)
            ->toContain($role['title'])
            ->toContain($role['description']);

        foreach ($role['points'] as $point) {
            expect($section)->toContain($point);
        }
    }

    expect(substr_count($section, '<svg'))->toBeGreaterThanOrEqual(3);
});

it('renders the centered bottom cta section with supporting points', function () {
    $html = (string) $this->get('/')->assertOk()->getContent();

    preg_match('/<section[^>]*id="mulai"[^>]*>.*?<\/section>/s', $html, $matches);
    $section = $matches[0] ?? '';

    expect($section)
        ->toContain('data-surface="brand"')
        ->toContain('text-center')
        ->toContain(__('home.cta.heading'))
        ->toContain(__('home.cta.description'))
        ->toContain(__('home.cta.primary'))
        ->toContain(__('home.cta.secondary'));

    foreach (__('home.cta.points') as $point) {
        expect($section)->toContain($point);
    }
});
