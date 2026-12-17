
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // CSS utama
                'resources/css/app.css',

                // CSS halaman Homify
                'resources/css/dashboard.css',
                'resources/css/my-bookings.css',
                'resources/css/payment.css',
                'resources/css/property-details.css',
                'resources/css/booking.css',
                'resources/css/profile.css',
                'resources/css/auth.css',

                // JavaScript
                'resources/js/app.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],

    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
