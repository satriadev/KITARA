<?php

declare(strict_types=1);

use App\Data\Matching\SkillRequirement;
use App\Enums\SkillType;
use App\Services\Matching\MatchingService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

it('renders the guest home with hero copy and auth links', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Kerja sesuai keahlian, bukan keterbatasan.')
        ->assertSee('KITARA mempertemukan penyandang disabilitas dengan lowongan, pelatihan, dan komunitas yang setara.')
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('Contoh tampilan. Data fiktif.');
});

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

it('links ready feature cards to existing routes and keeps soon cards unlinked', function () {
    $response = $this->get('/')->assertOk();

    foreach (config('showcase.features') as $feature) {
        $response->assertSee(__('home.features.items.'.$feature['key'].'.title'));

        if ($feature['status'] !== 'ready') {
            continue;
        }

        if (isset($feature['route'])) {
            expect(Route::has($feature['route']))->toBeTrue();
            $response->assertSee('href="'.route($feature['route']).'"', false);
        } else {
            $response->assertSee('href="'.$feature['anchor'].'"', false);
        }
    }

    $soon = Blade::render(<<<'BLADE'
        <x-home.feature-card
            :feature="['key' => 'sign', 'icon' => 'hand-raised', 'status' => 'soon']"
            title="Bahasa isyarat"
            description="Segera tersedia."
            badge-soon="Segera"
        />
        BLADE);

    expect($soon)->toContain('Segera')->not->toContain('<a ');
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

it('keeps the showcase match percentage consistent with MatchingService', function () {
    $preview = config('showcase.preview');
    $names = array_column($preview['requirements'], 'name');
    $requirements = array_map(
        fn (array $item, int $id) => new SkillRequirement($id, SkillType::from($item['type'])),
        $preview['requirements'],
        array_keys($names),
    );
    $applicantIds = array_keys(array_intersect($names, $preview['applicant_skills']));

    $result = (new MatchingService(requiredWeight: 3, optionalWeight: 1))->score($applicantIds, $requirements);

    expect($result->percentage)->toBe($preview['match_percentage']);
});
