@props([
    'action',
    'fieldId',
    'label',
    'button',
    'buttonLabel',
    'variant' => 'primary',
    'required' => false,
])
<form method="post" action="{{ $action }}" class="space-y-2">
    @csrf

    <x-form.field name="note" :id="$fieldId" :label="$label">
        <x-ui.textarea
            name="note"
            :id="$fieldId"
            rows="3"
            maxlength="1000"
            @required($required)
        />
    </x-form.field>

    <x-ui.button type="submit" :variant="$variant" :aria-label="$buttonLabel">{{ $button }}</x-ui.button>
</form>
