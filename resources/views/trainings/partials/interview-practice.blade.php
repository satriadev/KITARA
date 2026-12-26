<section
    aria-labelledby="interview-practice-heading"
    class="space-y-5 rounded-xl border border-line border-t-4 border-t-accent bg-surface p-5 shadow-sm sm:p-6"
    x-data="interviewPractice"
>
    <div class="flex items-start gap-3.5 border-b border-line pb-4">
        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-brand" aria-hidden="true">
            <x-heroicon-o-chat-bubble-bottom-center-text class="size-6" />
        </span>
        <div class="min-w-0">
            <h2 id="interview-practice-heading" class="text-xl font-bold text-ink">
                Latihan menyusun jawaban wawancara
            </h2>
            <p class="mt-1 text-sm text-ink-muted">
                Pilih pertanyaan umum, tulis jawaban Anda pada kolom di bawah, lalu tekan
                <span class="font-bold text-ink">Bacakan</span> untuk mendengarkannya.
                Jawaban hanya ada di halaman ini dan tidak disimpan di server.
            </p>
        </div>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="interview-question" class="font-bold text-ink">Pertanyaan umum</label>
        <select
            id="interview-question"
            x-model.number="selectedIndex"
            @change="applyQuestion()"
            class="block min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink focus-visible:outline-3 focus-visible:outline-focus"
        >
            <template x-for="(question, index) in questions" :key="index">
                <option :value="index" x-text="question.label"></option>
            </template>
        </select>
    </div>

    <x-form.field
        name="interview-answer"
        label="Jawaban Anda"
        hint="Tulis jawaban dengan contoh nyata, singkat dan jelas. Jawaban tidak disimpan di server."
    >
        <x-ui.textarea
            name="interview-answer"
            rows="6"
            maxlength="2000"
            x-model="answer"
            placeholder="Tulis draf jawaban wawancara Anda di sini..."
        />
    </x-form.field>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line/60 pt-3">
        <x-a11y.speak-button target="interview-answer" />
        <span class="text-xs text-ink-muted">
            Latihan berulang membantu meningkatkan rasa percaya diri saat wawancara kerja.
        </span>
    </div>
</section>
