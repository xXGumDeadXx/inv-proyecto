import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js',
                'resources/css/menu_lateral.css', 'resources/css/general.css'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
