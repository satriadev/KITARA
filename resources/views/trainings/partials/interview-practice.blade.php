<section aria-labelledby="interview-practice-heading" class="space-y-4" x-data="interviewPractice">
    <h2 id="interview-practice-heading" class="text-xl font-bold text-ink">Latihan menyusun jawaban wawancara</h2>

    <p class="text-ink-muted">
        Pilih pertanyaan umum, tulis jawaban Anda pada kolom di bawah, lalu tekan
        <span class="font-bold text-ink">Bacakan</span> untuk mendengarkannya.
        Jawaban hanya ada di halaman ini dan tidak disimpan di server.
    </p>

    <div class="flex flex-col gap-1">
        <label for="interview-question" class="font-bold text-ink">Pertanyaan umum</label>
        <select
            id="interview-question"
            x-model.number="selectedIndex"
            @change="applyQuestion()"
            class="block min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink"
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
        <x-ui.textarea name="interview-answer" rows="6" maxlength="2000" x-model="answer" />
    </x-form.field>

    <div>
        <x-a11y.speak-button target="interview-answer" />
    </div>
</section>
