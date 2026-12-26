@props([
    'tab',
    'label',
])

<button
    type="button"
    role="tab"
    id="tab-button-{{ $tab }}"
    aria-controls="tab-{{ $tab }}"
    :aria-selected="activeTab === '{{ $tab }}'"
    @click="activeTab = '{{ $tab }}'"
    class="inline-flex min-h-11 shrink-0 items-center border-b-2 px-1 text-sm font-bold transition-colors"
    :class="activeTab === '{{ $tab }}' ? 'border-brand text-brand' : 'border-transparent text-ink-muted hover:border-line-strong hover:text-ink'"
>{{ $label }}</button>
