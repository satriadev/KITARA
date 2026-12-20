<?php

declare(strict_types=1);

namespace App\Http\Requests\Community;

use App\Models\Comment;

class StoreCommentRequest extends CommunityTextRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Comment::class) === true;
    }

    protected function field(): string
    {
        return 'body';
    }

    protected function label(): string
    {
        return 'Isi komentar';
    }

    public function body(): string
    {
        return $this->text();
    }
}
