import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        // Écoute sur toutes les interfaces du conteneur Docker...
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        // ...mais le navigateur (sur le Mac) doit charger les fichiers via localhost
        hmr: {
            host: 'localhost',
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
