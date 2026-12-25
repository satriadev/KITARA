<x-layout.app title="Komunitas" :fluid="true">
    <div class="bg-surface-alt py-8">
        <div class="mx-auto grid w-full max-w-6xl grid-cols-1 gap-6 px-4 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-3">
                <x-community.sidebar-left />
            </div>

            <section aria-labelledby="community-heading" class="space-y-6 lg:col-span-6">
                <div>
                    <h1 id="community-heading" class="text-2xl font-bold text-ink">Komunitas KITARA</h1>
                    <p class="mt-1.5 text-ink-muted">
                        Ruang aman untuk berbagi cerita, berdiskusi, dan saling mendukung bersama seluruh anggota KITARA.
                    </p>
                </div>

                <x-ui.card>
                    <form method="post" action="{{ route('community.posts.store') }}" class="space-y-4">
                        @csrf

                        <h2 class="text-base font-bold text-ink">Buat Postingan Baru</h2>

                        <x-form.errors />

                        <div class="flex items-start gap-3">
                            <x-community.avatar :name="auth()->user()->name" class="mt-7" />
                            <div class="min-w-0 flex-1">
                                <x-form.field name="body" id="new-post-body" label="Isi postingan (wajib)">
                                    <x-ui.textarea
                                        name="body"
                                        id="new-post-body"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Bagikan cerita, pertanyaan, atau tips ke Komunitas…"
                                        required
                                    />
                                </x-form.field>
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-line pt-3">
                            <x-ui.button type="submit">Terbitkan postingan</x-ui.button>
                        </div>
                    </form>
                </x-ui.card>

                <div id="community-feed" class="space-y-4">
                    @forelse ($posts as $post)
                        <x-community.post-card :post="$post" />
                    @empty
                        <x-ui.empty-state title="Belum ada postingan" icon="chat-bubble-left-ellipsis">
                            Jadilah yang pertama membagikan kabar atau pertanyaan di Komunitas.
                        </x-ui.empty-state>
                    @endforelse
                </div>

                {{ $posts->links() }}
            </section>

            <div class="lg:col-span-3">
                <x-community.sidebar-right />
            </div>
        </div>
    </div>
</x-layout.app>
