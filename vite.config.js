import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/style.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            // Bootstrap 5.3 still uses @import; keep the build log clean
            scss: { quietDeps: true, api: 'modern-compiler', silenceDeprecations: ['import', 'global-builtin', 'color-functions'] },
        },
    },
});
