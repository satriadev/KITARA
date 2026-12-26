@props([
    'approveAction',
    'rejectAction',
    'decisionId',
    'noteId',
    'title',
])
<form
    method="post"
    action="{{ $approveAction }}"
    x-data="moderationAction(@js($approveAction), @js($rejectAction))"
    :action="actionUrl"
    class="grid gap-4 md:grid-cols-[12rem_1fr_auto] md:items-start"
>
    @csrf

    <x-form.field name="decision" :id="$decisionId" label="Keputusan">
        <select
            id="{{ $decisionId }}"
            x-model="decision"
            class="block min-h-11 w-full rounded-lg border border-line-strong bg-surface px-3 py-2 text-ink"
        >
            <option value="approve">Setujui</option>
            <option value="reject">Tolak</option>
        </select>
    </x-form.field>

    <div class="flex flex-col gap-1">
        <label for="{{ $noteId }}" class="font-bold text-ink" x-text="noteLabel">Catatan persetujuan (opsional)</label>
        <x-ui.textarea
            name="note"
            :id="$noteId"
            rows="2"
            maxlength="1000"
            placeholder="Tulis catatan untuk pemberi kerja"
            x-bind:required="isReject"
        />
    </div>

    <div class="md:pt-7">
        <button
            type="submit"
            :aria-label="submitLabel + ' lowongan: ' + @js($title)"
            :class="isReject ? 'bg-danger text-on-brand hover:bg-danger-hover' : 'bg-brand text-on-brand hover:bg-brand-hover'"
            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-lg px-5 font-bold transition-colors md:w-auto"
            x-text="submitLabel"
        >Setujui</button>
    </div>
</form>
