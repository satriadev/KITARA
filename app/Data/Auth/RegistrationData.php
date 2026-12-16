<?php

declare(strict_types=1);

namespace App\Data\Auth;

use App\Enums\DisabilityType;
use App\Enums\Role;

readonly class RegistrationData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public Role $role,
        public ?DisabilityType $disabilityType,
    ) {}
}
