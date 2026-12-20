<?php

declare(strict_types=1);

namespace App\Http\Requests\Community;

class StoreReportRequest extends CommunityTextRequest
{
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
