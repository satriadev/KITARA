import js from '@eslint/js';
import globals from 'globals';

export default [
    {
        ignores: ['vendor/**', 'node_modules/**', 'public/**', 'storage/**', 'bootstrap/cache/**'],
    },
    js.configs.recommended,
    {
        files: ['resources/js/**/*.js'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: { ...globals.browser },
        },
        linterOptions: {
            // Komentar eslint-disable diabaikan sepenuhnya: aturan tidak bisa ditekan.
            noInlineConfig: true,
            reportUnusedDisableDirectives: 'error',
        },
        rules: {
            complexity: ['error', 10],
            'max-depth': ['error', 3],
            'max-params': ['error', 4],
            'max-lines-per-function': ['error', { max: 30, skipBlankLines: true, skipComments: true }],
            'no-console': 'error',
            'no-var': 'error',
            'prefer-const': 'error',
            'no-unused-vars': 'error',
            eqeqeq: 'error',
        },
    },
];
