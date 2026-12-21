<x-layout.app title="Komunitas">
    <section aria-labelledby="community-heading" class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 id="community-heading" class="text-2xl font-bold text-ink">Komunitas</h1>
            <p class="mt-2 max-w-prose text-ink-muted">
                Ruang berbagi untuk semua pengguna KITARA. Sampaikan kabar, tanya jawab,
                dan beri dukungan kepada sesama. Jaga bahasa yang santun dan hormati privasi orang lain.
            </p>
        </div>

        <x-ui.card>
            <form method="post" action="{{ route('community.posts.store') }}" class="space-y-4">
                @csrf

                <x-form.errors />

                <x-form.field name="body" id="new-post-body" label="Isi postingan (wajib)">
                    <x-ui.textarea
                        name="body"
                        id="new-post-body"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tulis postingan untuk Komunitas…"
                        required
                    />
                </x-form.field>

                <x-ui.button type="submit">Terbitkan postingan</x-ui.button>
            </form>
        </x-ui.card>

        @forelse ($posts as $post)
            <x-community.post-card :post="$post" />
        @empty
            <x-ui.empty-state title="Belum ada postingan" icon="chat-bubble-left-ellipsis">
                Jadilah yang pertama membagikan kabar atau pertanyaan di Komunitas.
            </x-ui.empty-state>
        @endforelse

        {{ $posts->links() }}
    </section>
</x-layout.app>
