<?php

declare(strict_types=1);

use App\View\Components\Learning\Video;

it('builds a youtube-nocookie embed url from valid youtube urls', function (string $url, string $expected) {
    $component = new Video($url, 'Video materi');

    expect($component->embedUrl())->toBe($expected);
})->with([
    'watch url' => [
        'https://www.youtube.com/watch?v=AZ8pT075NFI',
        'https://www.youtube-nocookie.com/embed/AZ8pT075NFI',
    ],
    'short url' => [
        'https://youtu.be/bEwC4D18vdA',
        'https://www.youtube-nocookie.com/embed/bEwC4D18vdA',
    ],
    'embed url' => [
        'https://www.youtube-nocookie.com/embed/NaafQwd0XEY',
        'https://www.youtube-nocookie.com/embed/NaafQwd0XEY',
    ],
]);

it('rejects non-youtube urls and invalid video ids', function (string $url) {
    $component = new Video($url, 'Video materi');

    expect($component->embedUrl())->toBeNull();
})->with([
    'non-youtube host' => ['https://example.com/watch?v=AZ8pT075NFI'],
    'missing id' => ['https://www.youtube.com/watch'],
    'short id' => ['https://www.youtube.com/watch?v=short'],
    'invalid chars' => ['https://www.youtube.com/watch?v=bad!id12345'],
]);
