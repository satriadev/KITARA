<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class OtpThrottledException extends RuntimeException
{
    public function __construct(
        public readonly int $remainingSeconds,
    ) {
        parent::__construct("Tunggu {$remainingSeconds} detik sebelum mengirim ulang kode OTP.");
    }
}
