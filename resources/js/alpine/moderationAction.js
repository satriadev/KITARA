import Alpine from 'alpinejs';

Alpine.data('moderationAction', (approveUrl, rejectUrl, initial = 'approve') => ({
    decision: initial,
    approveUrl,
    rejectUrl,

    get actionUrl() {
        return this.decision === 'reject' ? this.rejectUrl : this.approveUrl;
    },

    get isReject() {
        return this.decision === 'reject';
    },

    get noteLabel() {
        return this.isReject ? 'Alasan penolakan (wajib)' : 'Catatan persetujuan (opsional)';
    },

    get submitLabel() {
        return this.isReject ? 'Tolak' : 'Setujui';
    },
}));
