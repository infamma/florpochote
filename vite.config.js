import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            publicDirectory: 'public', // tu carpeta pública real
            buildDirectory: 'build',        // mantiene /build
        }),
    ],
    build: {
        sourcemap: false,
        minify: 'esbuild',
    },
});
