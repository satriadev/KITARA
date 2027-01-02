<?php

declare(strict_types=1);

namespace App\View\Components\Layout;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

final class NavLinks extends Component
{
    /** @var array<string, array{label: string, url: string|null, route: string|null, icon: string, active: list<string>, warning?: bool}> */
    private const ITEMS = [
        'features' => [
            'label' => 'Fitur',
            'url' => '/#fitur',
            'route' => null,
            'icon' => 'heroicon-o-squares-2x2',
            'active' => [],
        ],
        'how_it_works' => [
            'label' => 'Cara kerja',
            'url' => '/#cara-kerja',
            'route' => null,
            'icon' => 'heroicon-o-list-bullet',
            'active' => [],
        ],
        'about' => [
            'label' => 'Tentang',
            'url' => null,
            'route' => 'about',
            'icon' => 'heroicon-o-information-circle',
            'active' => ['about'],
        ],
        'jobs' => [
            'label' => 'Lowongan',
            'url' => null,
            'route' => 'jobs.index',
            'icon' => 'heroicon-o-briefcase',
            'active' => ['jobs.index', 'jobs.show'],
        ],
        'events' => [
            'label' => 'Acara',
            'url' => null,
            'route' => 'events.index',
            'icon' => 'heroicon-o-calendar-days',
            'active' => ['events.index', 'events.show'],
        ],
        'community' => [
            'label' => 'Komunitas',
            'url' => null,
            'route' => 'community.index',
            'icon' => 'heroicon-o-users',
            'active' => ['community.*'],
        ],
        'learn' => [
            'label' => 'Belajar',
            'url' => null,
            'route' => 'trainings.index',
            'icon' => 'heroicon-o-academic-cap',
            'active' => ['trainings.*'],
        ],
        'applications' => [
            'label' => 'Lamaran Saya',
            'url' => null,
            'route' => 'applications.index',
            'icon' => 'heroicon-o-document-text',
            'active' => ['applications.*'],
        ],
        'trainings' => [
            'label' => 'Pelatihan',
            'url' => null,
            'route' => 'trainings.index',
            'icon' => 'heroicon-o-academic-cap',
            'active' => ['trainings.*'],
        ],
        'sign_lessons' => [
            'label' => 'Bahasa Isyarat',
            'url' => null,
            'route' => 'sign-lessons.index',
            'icon' => 'heroicon-o-hand-raised',
            'active' => ['sign-lessons.*'],
        ],
        'employer_jobs' => [
            'label' => 'Lowongan Saya',
            'url' => null,
            'route' => 'employer.jobs.index',
            'icon' => 'heroicon-o-clipboard-document-list',
            'active' => ['employer.jobs.*'],
        ],
        'my_events' => [
            'label' => 'Acara Saya',
            'url' => null,
            'route' => 'events.mine',
            'icon' => 'heroicon-o-calendar-days',
            'active' => ['events.mine', 'events.create', 'events.edit'],
        ],
        'admin' => [
            'label' => 'Panel Admin',
            'url' => null,
            'route' => 'admin.dashboard',
            'icon' => 'heroicon-o-shield-check',
            'active' => ['admin.*'],
        ],
        'otp' => [
            'label' => 'Verifikasi OTP',
            'url' => null,
            'route' => 'otp.notice',
            'icon' => 'heroicon-o-key',
            'active' => ['otp.notice'],
            'warning' => true,
        ],
    ];

    /** @var array<string, array{primary: list<string>, overflow: list<string>, label: string}> */
    private const MENUS = [
        'guest' => [
            'primary' => ['how_it_works', 'features', 'about'],
            'overflow' => ['jobs', 'events', 'community', 'trainings', 'sign_lessons'],
            'label' => 'Lainnya',
        ],
        'applicant' => [
            'primary' => ['jobs', 'events', 'community'],
            'overflow' => ['applications', 'trainings', 'sign_lessons'],
            'label' => 'Lainnya',
        ],
        'employer' => [
            'primary' => ['employer_jobs', 'community', 'events'],
            'overflow' => ['jobs', 'trainings', 'sign_lessons'],
            'label' => 'Lihat lebih banyak',
        ],
        'general' => [
            'primary' => ['events', 'community', 'learn'],
            'overflow' => ['my_events', 'sign_lessons'],
            'label' => 'Lainnya',
        ],
        'admin' => [
            'primary' => ['admin', 'community', 'events'],
            'overflow' => ['jobs', 'trainings', 'sign_lessons'],
            'label' => 'Lainnya',
        ],
    ];

    /** @var list<array{label: string, href: string, icon: string, active: bool, warning: bool}> */
    public array $primary;

    /** @var list<array{label: string, href: string, icon: string, active: bool, warning: bool}> */
    public array $overflow;

    public string $overflowLabel;

    public bool $overflowActive;

    public bool $mobile;

    public function __construct(string $mode = 'desktop')
    {
        $this->mobile = $mode === 'mobile';
        $user = auth()->user();
        $menuKey = $user instanceof User ? $user->role->value : 'guest';
        $menu = self::MENUS[$menuKey];
        $overflowKeys = $menu['overflow'];

        if ($user instanceof User && $user->email_verified_at === null) {
            array_unshift($overflowKeys, 'otp');
        }

        $this->primary = $this->buildItems($menu['primary']);
        $this->overflow = $this->buildItems($overflowKeys, $user instanceof User ? null : 'login');
        $this->overflowLabel = $menu['label'];
        $this->overflowActive = in_array(true, array_column($this->overflow, 'active'), true);
    }

    public function render(): View
    {
        return view('components.layout.nav-links');
    }

    /**
     * @param  list<string>  $keys
     * @return list<array{label: string, href: string, icon: string, active: bool, warning: bool}>
     */
    private function buildItems(array $keys, ?string $routeOverride = null): array
    {
        $items = [];

        foreach ($keys as $key) {
            $definition = self::ITEMS[$key];
            $routeName = $routeOverride ?? $definition['route'];
            $href = $routeName !== null
                ? route($routeName)
                : url((string) $definition['url']);

            $items[] = [
                'label' => $definition['label'],
                'href' => $href,
                'icon' => $definition['icon'],
                'active' => $this->isActive($definition['active']),
                'warning' => $definition['warning'] ?? false,
            ];
        }

        return $items;
    }

    /** @param  list<string>  $patterns */
    private function isActive(array $patterns): bool
    {
        $routeName = request()->route()?->getName();

        return $patterns !== [] && $routeName !== null && Str::is($patterns, $routeName);
    }
}
