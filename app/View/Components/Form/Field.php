<?php

declare(strict_types=1);

namespace App\View\Components\Form;

use Illuminate\Contracts\View\View;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\Component;

class Field extends Component
{
    public ?string $hintId;

    public string $errorId;

    public ?string $error;

    public function __construct(
        public string $name,
        public string $label,
        public ?string $hint = null,
    ) {
        $this->hintId = $hint !== null && $hint !== '' ? $name.'-hint' : null;
        $this->errorId = $name.'-error';
        $errors = app('view')->shared('errors') ?? session('errors');
        $this->error = $errors instanceof ViewErrorBag ? $errors->first($name) : null;
    }

    public function render(): View
    {
        return view('components.form.field');
    }
}
