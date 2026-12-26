@props([
    'action',
    'fieldId',
    'label',
    'button',
    'buttonLabel',
    'variant' => 'primary',
    'required' => false,
    'rows' => 3,
])
<form method="post" action="{{ $action }}" class="flex h-full flex-col gap-3">
    @csrf

    <x-form.field name="note" :id="$fieldId" :label="$label">
        <x-ui.textarea
            name="note"
            :id="$fieldId"
            :rows="$rows"
            maxlength="1000"
            :required="$required"
        />
    </x-form.field>

    <div class="mt-auto">
        <x-ui.button type="submit" :variant="$variant" :aria-label="$buttonLabel">{{ $button }}</x-ui.button>
    </div>
</form>
