import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    build: {
        target: ['chrome90', 'edge90', 'firefox90', 'safari15', 'ios15'],
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/student.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
