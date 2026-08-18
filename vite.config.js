import { defineConfig } from 'vite'
import { fileURLToPath, URL } from 'url'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import Components from 'unplugin-vue-components/vite';
import {PrimeVueResolver} from '@primevue/auto-import-resolver';
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    server: {
        port: 3000,
        // Bind to all interfaces so the port is reachable from outside the
        // container. This alone is not enough: laravel-vite-plugin writes the
        // bind address into public/hot, so the browser was being handed
        // "http://0.0.0.0:3000" -- a bind-any address, not something it can
        // fetch from. hmr.host below overrides what gets advertised.
        host: process.env.VITE_HOST || 'localhost',
        hmr: {
            host: process.env.VITE_HMR_HOST || 'localhost',
        },
        // The page is served from a custom domain (see HRMS_DOMAIN in the root
        // .env), but the dev server answers on a different port -- a different
        // origin. Vite 7 blocks both halves of that by default: it rejects Host
        // headers it does not recognise, and its CORS policy trusts only
        // localhost origins. Both lists stay permissive for localhost so
        // http://localhost:8000 keeps working alongside the domain.
        allowedHosts: [process.env.VITE_APP_DOMAIN, 'localhost', '127.0.0.1'].filter(Boolean),
        cors: {
            origin: [
                /^https?:\/\/localhost(:\d+)?$/,
                /^https?:\/\/127\.0\.0\.1(:\d+)?$/,
                ...(process.env.VITE_APP_DOMAIN
                    ? [new RegExp('^https?://' + process.env.VITE_APP_DOMAIN.replace(/\./g, '\\.') + '(:\\d+)?$')]
                    : []),
            ],
        },
        watch: {
            // Windows bind mounts deliver no inotify events into the container,
            // so HMR never fires without polling. docker-compose.yml sets
            // CHOKIDAR_USEPOLLING on the node service; outside Docker this
            // stays off so we don't burn CPU for nothing.
            usePolling: process.env.CHOKIDAR_USEPOLLING === 'true',
            interval: 300,
            ignored: ['**/storage/framework/views/**'],
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/views/web/main.ts'],
            refresh: false,
        }),
        vue(),
        tailwindcss(),
        Components({
            resolvers: [
                PrimeVueResolver(),
            ]
        })
    ],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/views/web', import.meta.url)),
            '@mobile': fileURLToPath(new URL('./resources/views/mobile', import.meta.url)),
            '@public': fileURLToPath(new URL('./public', import.meta.url)),
            vue: 'vue/dist/vue.esm-bundler.js',
        }
    },
    css: {
        preprocessorOptions: {
            scss: {
                silenceDeprecations: ["legacy-js-api"],
            },
        },
    },
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        rollupOptions: {
            output: {
                manualChunks: {
                    vue: ['vue', 'vuex', 'vue-router'],
                    bootstrap: ['bootstrap'],
                    primevue: ['primevue', '@primeuix/themes/aura'],
                    utils: ['xlsx']
                }
            }
        },
        chunkSizeWarningLimit: 1500
    }
})