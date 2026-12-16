@props([
    'title' => 'Perbaiki kesalahan berikut:',
])
@if ($errors->any())
    <div
        role="alert"
        tabindex="-1"
        x-data="autoFocus"
        {{ $attributes->merge(['class' => 'rounded-lg border border-danger-line bg-danger-surface px-4 py-3 text-danger-ink']) }}
    >
        <h2 class="flex items-center gap-2 font-bold">
            <x-heroicon-o-exclamation-circle class="size-5 shrink-0 text-danger-icon" />
            <span>{{ $title }}</span>
        </h2>

        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->getMessages() as $field => $messages)
                @foreach ($messages as $message)
                    <li>
                        <a href="#{{ $field }}" class="font-bold underline">{{ $message }}</a>
                    </li>
                @endforeach
            @endforeach
        </ul>
    </div>
@endif
