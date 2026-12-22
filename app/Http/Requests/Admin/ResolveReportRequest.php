<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

/**
 * Both report decisions (uphold or dismiss) take no input, so they
 * share this single request; authorization lives in the parent class.
 */
final class ResolveReportRequest extends ModerateReportRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [];
    }
}
