import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        // Enable code splitting for dynamic imports
        rollupOptions: {
            output: {
                // Create separate chunks for large libraries
                manualChunks: {
                    'apexcharts': ['apexcharts'],
                    'flatpickr': ['flatpickr'],
                },
            },
        },
        // Increase chunk size warning limit (ApexCharts is ~580KB minified)
        chunkSizeWarningLimit: 600,
    },
});
