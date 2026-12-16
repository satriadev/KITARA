<?php

declare(strict_types=1);

namespace App\Data\Profile;

readonly class ProfileData
{
    public function __construct(
        public string $name,
        public ?string $phone,
        public ?string $bio,
    ) {}
}
