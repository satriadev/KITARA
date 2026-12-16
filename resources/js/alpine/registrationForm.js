import Alpine from 'alpinejs';

Alpine.data('registrationForm', (initialRole = '') => ({
    role: initialRole,

    isApplicant() {
        return this.role === 'applicant';
    },
}));
