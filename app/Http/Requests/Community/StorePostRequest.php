<?php

declare(strict_types=1);

namespace App\Http\Requests\Community;

use App\Models\Post;

class StorePostRequest extends CommunityTextRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Post::class) === true;
    }

    protected function field(): string
    {
        return 'body';
    }

    protected function label(): string
    {
        return 'Isi postingan';
    }

    public function body(): string
    {
        return $this->text();
    }
}
