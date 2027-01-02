<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

function aboutSection(string $html, string $id): string
{
    $start = strpos($html, 'id="'.$id.'"');
    expect($start)->not->toBeFalse();

    $end = strpos($html, '</section>', (int) $start);

    return substr($html, (int) $start, (int) $end - (int) $start);
}

it('renders the about page for guests without redirecting', function () {
    $this->get('/tentang')->assertOk()->assertSee('Tentang KITARA');
});

it('renders the about page for every authenticated role without redirecting', function (string $role) {
    $user = User::factory()->{$role}()->create();

    $this->actingAs($user)->get(route('about'))->assertOk()->assertSee('Tentang KITARA');
})->with(['applicant', 'general', 'employer', 'admin']);

it('has one h1 and two sections: about KITARA and the team', function () {
    $html = (string) $this->get('/tentang')->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and(substr_count($html, '<section'))->toBe(2)
        ->and($html)->toContain('<main id="main-content"')
        ->and($html)->toContain('id="tentang"')
        ->and($html)->toContain('id="tim"');

    foreach (['id="teknis"', 'id="kredit"', 'id="kontak"', 'id="mulai"', 'Isi halaman', 'Lompat ke bagian teknis', 'Batas yang kami ketahui', 'Menemukan kendala?'] as $removed) {
        expect($html)->not->toContain($removed);
    }
});

it('does not query the database', function () {
    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get('/tentang')->assertOk();

    expect(DB::getQueryLog())->toBeEmpty();

    DB::disableQueryLog();
});

it('shows team members and hides the demo notice by default', function () {
    $response = $this->get('/tentang')->assertOk();

    $response->assertSee('I Putu Satria Mahatama')
        ->assertSee('I Komang Putra Mahardika')
        ->assertDontSee('Ini versi demo');

    config(['about.demo_notice' => true]);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('Ini versi demo');
});

it('renders ready feature cards with routes and soon cards without links', function () {
    config(['showcase.features' => [
        ['key' => 'jobs', 'icon' => 'briefcase', 'status' => 'ready', 'route' => 'jobs.index'],
        ['key' => 'training', 'icon' => 'academic-cap', 'status' => 'soon'],
    ]]);

    $html = (string) $this->get('/tentang')->assertOk()->getContent();
    $section = aboutSection($html, 'tentang');

    expect(Route::has('jobs.index'))->toBeTrue()
        ->and($section)->toContain('href="'.route('jobs.index').'"')
        ->and($section)->toContain('Segera')
        ->and($section)->not->toContain(route('trainings.index'));
});

it('marks external links safe and links the repository inside the team section', function () {
    config(['about.repo_url' => 'https://github.com/example/kitara']);

    $html = (string) $this->get('/tentang')->assertOk()->getContent();
    $section = aboutSection($html, 'tim');

    expect($section)->toContain('https://github.com/example/kitara')
        ->and($section)->toContain('rel="noopener noreferrer"');

    preg_match_all('/<a\b[^>]*href="(https?:\/\/[^"]*)"[^>]*>/i', $html, $external, PREG_SET_ORDER);
    $localHost = parse_url(url('/'), PHP_URL_HOST);
    $remote = array_filter($external, fn (array $match): bool => parse_url($match[1], PHP_URL_HOST) !== $localHost);

    expect($remote)->not->toBeEmpty();

    foreach ($remote as $match) {
        expect($match[0])->toContain('rel="noopener noreferrer"');
    }
});

it('does not link the removed credits section from the footer', function () {
    $html = (string) $this->get('/tentang')->assertOk()->getContent();

    expect($html)->not->toContain('#kredit')
        ->not->toContain('Kredit gambar');
});
