@if (session('success') || session('status') || session('error') || session('warning'))
    <div class="mx-auto w-full max-w-6xl space-y-3 px-4 pt-4">
        @if (session('success'))
            <x-ui.alert variant="success" title="Berhasil">{{ session('success') }}</x-ui.alert>
        @endif
        @if (session('status'))
            <x-ui.alert variant="success" title="Berhasil">{{ session('status') }}</x-ui.alert>
        @endif
        @if (session('warning'))
            <x-ui.alert variant="warning" title="Perhatian">{{ session('warning') }}</x-ui.alert>
        @endif
        @if (session('error'))
            <x-ui.alert variant="danger" title="Terjadi kesalahan">{{ session('error') }}</x-ui.alert>
        @endif
    </div>
@endif
