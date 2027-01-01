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

it('has one h1, all section anchors, and a table of contents targeting existing ids', function () {
    config(['about.contact_email' => 'tim@example.test']);

    $html = (string) $this->get('/tentang')->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<main id="main-content"');

    preg_match('/<nav[^>]*aria-label="Isi halaman"[^>]*>(.*?)<\/nav>/s', $html, $nav);
    expect($nav)->not->toBeEmpty();

    preg_match_all('/href="#([^"]+)"/', $nav[1] ?? '', $targets);

    foreach (['tentang', 'latar-belakang', 'yang-kami-bangun', 'nilai', 'aksesibilitas', 'kepercayaan', 'tim', 'teknis', 'kredit', 'kontak'] as $id) {
        expect($html)->toContain('id="'.$id.'"')
            ->and($targets[1])->toContain($id);
    }
});

it('does not query the database', function () {
    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get('/tentang')->assertOk();

    expect(DB::getQueryLog())->toBeEmpty();

    DB::disableQueryLog();
});

it('hides the contact section and link while no email is configured', function () {
    config(['about.contact_email' => null]);

    $html = (string) $this->get('/tentang')->assertOk()->getContent();

    expect($html)->not->toContain('id="kontak"')
        ->not->toContain('href="#kontak"')
        ->not->toContain('mailto:');
});

it('shows the contact section with a mailto link when an email is configured', function () {
    config(['about.contact_email' => 'tim@example.test']);

    $response = $this->get('/tentang')->assertOk();

    $response->assertSee('id="kontak"', false)
        ->assertSee('href="#kontak"', false)
        ->assertSee('href="mailto:tim@example.test"', false);
});

it('shows team members and hides optional institution and demo notice when absent', function () {
    $response = $this->get('/tentang')->assertOk();

    $response->assertSee('I Putu Satria Mahatama')
        ->assertSee('I Komang Putra Mahardika')
        ->assertSee('UNUD x INSTIKI')
        ->assertDontSee('Ini versi demo');

    config(['about.institution' => null, 'about.demo_notice' => true]);

    $this->get('/tentang')
        ->assertOk()
        ->assertDontSee('UNUD x INSTIKI')
        ->assertSee('Ini versi demo');
});

it('renders ready feature cards with routes and soon cards without links', function () {
    config(['showcase.features' => [
        ['key' => 'jobs', 'icon' => 'briefcase', 'status' => 'ready', 'route' => 'jobs.index'],
        ['key' => 'training', 'icon' => 'academic-cap', 'status' => 'soon'],
    ]]);

    $html = (string) $this->get('/tentang')->assertOk()->getContent();
    $section = aboutSection($html, 'yang-kami-bangun');

    expect(Route::has('jobs.index'))->toBeTrue()
        ->and($section)->toContain('href="'.route('jobs.index').'"')
        ->and($section)->toContain('Segera')
        ->and($section)->not->toContain(route('trainings.index'));
});

it('uses an accessible tech table and marks external links safe', function () {
    $html = (string) $this->get('/tentang')->assertOk()->getContent();

    expect($html)->toContain('<caption')
        ->and($html)->toContain('scope="col"')
        ->and($html)->toContain('scope="row"');

    preg_match_all('/<a\b[^>]*href="(https?:\/\/[^"]*)"[^>]*>/i', $html, $external, PREG_SET_ORDER);
    $localHost = parse_url(url('/'), PHP_URL_HOST);
    $remote = array_filter($external, fn (array $match): bool => parse_url($match[1], PHP_URL_HOST) !== $localHost);

    expect($remote)->not->toBeEmpty();

    foreach ($remote as $match) {
        expect($match[0])->toContain('rel="noopener noreferrer"');
    }
});

it('links the footer credit entry to the credits section', function () {
    $html = (string) $this->get('/tentang')->assertOk()->getContent();

    expect($html)->toContain('href="'.route('about').'#kredit"')
        ->and($html)->toContain('Kredit gambar');
});
