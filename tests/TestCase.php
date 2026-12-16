<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests must not depend on built frontend assets (public/build is gitignored
        // and absent in CI when the quality gate runs before the Vite build).
        $this->withoutVite();
    }
}
