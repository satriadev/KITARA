<?php

declare(strict_types=1);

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
    $modal = Blade::render('<x-ui.modal id="demo" title="Judul">Isi</x-ui.modal>');
    $speak = Blade::render('<x-a11y.speak-button text="Halo dunia" />');

    expect($modal)
        ->toContain('<dialog')
        ->toContain('aria-labelledby="demo-title"')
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

it('renders layout landmarks, language, skip link, and title', function () {
    $this->withoutVite();

    $html = Blade::render('<x-layout.app title="Beranda"><h1>Halo</h1></x-layout.app>');

    expect($html)
        ->toContain('lang="id"')
        ->toContain('<title>Beranda — KITARA</title>')
        ->toContain('href="#main-content"')
        ->toContain('<header')
        ->toContain('<nav aria-label="Utama"')
        ->toContain('<main id="main-content"')
        ->toContain('<footer')
        ->toContain('images/brand/logo_txt_right.svg')
        ->toContain('images/brand/logo_white.svg');
});
