@if (session('success') || session('status') || session('error') || session('warning'))
    <div class="fixed inset-x-4 top-4 z-50 mx-auto max-h-[calc(100dvh-2rem)] w-auto max-w-xl space-y-3 overflow-y-auto">
        @if (session('success'))
            <div x-data="flashMessage" x-show="show" x-transition.opacity.duration.300ms>
                <x-ui.alert variant="success" title="Berhasil">{{ session('success') }}</x-ui.alert>
            </div>
        @endif
        @if (session('status'))
            <div x-data="flashMessage" x-show="show" x-transition.opacity.duration.300ms>
                <x-ui.alert variant="success" title="Berhasil">{{ session('status') }}</x-ui.alert>
            </div>
        @endif
        @if (session('warning'))
            <x-ui.alert variant="warning" title="Perhatian">{{ session('warning') }}</x-ui.alert>
        @endif
        @if (session('error'))
            <x-ui.alert variant="danger" title="Terjadi kesalahan">{{ session('error') }}</x-ui.alert>
        @endif
    </div>
@endif
