<?php

declare(strict_types=1);

namespace App\Http\Requests\Community;

use App\Models\ContentReport;

class StoreReportRequest extends CommunityTextRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', ContentReport::class) === true;
    }

    protected function field(): string
    {
        return 'reason';
    }

    protected function label(): string
    {
        return 'Alasan laporan';
    }

    public function reason(): string
    {
        return $this->text();
    }
}
