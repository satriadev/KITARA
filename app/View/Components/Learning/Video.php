<?php

declare(strict_types=1);

namespace App\View\Components\Learning;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class Video extends Component
{
    /** @var list<string> */
    private const HOSTS = [
        'www.youtube.com',
        'youtube.com',
        'm.youtube.com',
        'youtu.be',
        'www.youtube-nocookie.com',
    ];

    public function __construct(
        public readonly string $url,
        public readonly string $title,
    ) {}

    public function embedUrl(): ?string
    {
        $id = $this->videoId();

        return $id === null ? null : 'https://www.youtube-nocookie.com/embed/'.$id;
    }

    public function render(): View
    {
        return view('components.learning.video');
    }

    private function videoId(): ?string
    {
        $parts = parse_url($this->url);

        if (! is_array($parts)) {
            return null;
        }

        $host = $parts['host'] ?? '';

        if (! in_array($host, self::HOSTS, true)) {
            return null;
        }

        $path = $parts['path'] ?? '';
        $candidate = match (true) {
            $host === 'youtu.be' => ltrim($path, '/'),
            str_starts_with($path, '/embed/') => substr($path, strlen('/embed/')),
            default => $this->queryId($parts['query'] ?? ''),
        };

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $candidate) === 1 ? $candidate : null;
    }

    private function queryId(string $query): string
    {
        parse_str($query, $params);
        $value = $params['v'] ?? '';

        return is_string($value) ? $value : '';
    }
}
