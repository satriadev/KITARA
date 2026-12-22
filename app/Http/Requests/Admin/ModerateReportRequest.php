<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\ContentReport;
use Illuminate\Foundation\Http\FormRequest;

abstract class ModerateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        $report = $this->route('report');

        return $report instanceof ContentReport
            && $this->user()?->can('moderate', $report) === true;
    }
}
