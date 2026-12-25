<x-layout.app title="Komunitas" :fluid="true">
    <div class="bg-surface-alt py-6 sm:py-8">
        <div class="mx-auto grid w-full max-w-6xl grid-cols-1 gap-5 px-4 sm:gap-6 lg:grid-cols-12 lg:items-start">
            <div class="hidden min-w-0 lg:sticky lg:top-24 lg:col-span-3 lg:block lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto lg:overscroll-contain lg:pr-1 lg:[scrollbar-width:thin]">
                <x-community.sidebar-left />
            </div>

            <section aria-labelledby="community-heading" class="min-w-0 space-y-5 lg:col-span-6 sm:space-y-6">
                <header class="overflow-hidden rounded-lg border border-line border-t-4 border-t-accent bg-brand p-5 text-on-brand shadow-sm sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg bg-brand-hover sm:size-12" aria-hidden="true">
                            <x-heroicon-o-users class="size-6" />
                        </span>
                        <div class="min-w-0">
                            <h1 id="community-heading" class="text-2xl font-bold text-on-brand sm:text-3xl">Komunitas KITARA</h1>
                            <p class="mt-1.5 max-w-2xl text-brand-soft">
                                Ruang aman untuk berbagi cerita, berdiskusi, dan saling mendukung bersama seluruh anggota KITARA.
                            </p>
                        </div>
                    </div>
                </header>

                <x-ui.card class="border-t-4 border-t-brand">
                    <form method="post" action="{{ route('community.posts.store') }}" class="space-y-4">
                        @csrf

                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand" aria-hidden="true">
                                <x-heroicon-o-pencil-square class="size-5" />
                            </span>
                            <h2 class="text-base font-bold text-ink">Buat Postingan Baru</h2>
                        </div>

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
                                        class="scroll-mt-24"
                                        required
                                    />
                                </x-form.field>
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-line pt-3">
                            <x-ui.button type="submit" variant="primary">
                                <x-heroicon-o-paper-airplane class="size-5" aria-hidden="true" />
                                Terbitkan postingan
                            </x-ui.button>
                        </div>
                    </form>
                </x-ui.card>

                <div id="community-feed" class="scroll-mt-24 space-y-4">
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

            <div class="min-w-0 lg:sticky lg:top-24 lg:col-span-3 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto lg:overscroll-contain lg:pr-1 lg:[scrollbar-width:thin]">
                <x-community.sidebar-right />
            </div>
        </div>
    </div>
</x-layout.app>
