
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                // Profil Karyawan - Cetak A4
                'resources/css/karyawan-print.css',
                'resources/js/karyawan-print.js',

                // Klien Perorangan - Cetak A4
                'resources/css/klien-perorangan-print.css',
            ],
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
