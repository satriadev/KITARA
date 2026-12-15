<?php

declare(strict_types=1);

arch()->preset()->php();
arch()->preset()->security();

arch('application code declares strict types')
    ->expect('App')
    ->toUseStrictTypes();

arch('controllers keep the Controller suffix')
    ->expect('App\Http\Controllers')
    ->toHaveSuffix('Controller');

arch('controllers do not touch the database layer directly')
    ->expect('App\Http\Controllers')
    ->not->toUse(['Illuminate\Support\Facades\DB', 'Illuminate\Database\Query\Builder']);

arch('services use the Service suffix')
    ->expect('App\Services')
    ->toHaveSuffix('Service');

arch('services do not depend on the HTTP request')
    ->expect('App\Services')
    ->not->toUse(['Illuminate\Http\Request', 'Illuminate\Support\Facades\Request', 'Illuminate\Support\Facades\Auth']);

arch('models do not depend on the HTTP layer')
    ->expect('App\Models')
    ->not->toUse('App\Http');

arch('enums are string-backed')
    ->expect('App\Enums')
    ->toBeStringBackedEnums();

arch('data objects are readonly')
    ->expect('App\Data')
    ->toBeReadonly();
