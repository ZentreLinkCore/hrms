import { defineConfig } from 'vite'
import { fileURLToPath, URL } from 'url'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import Components from 'unplugin-vue-components/vite';
import {PrimeVueResolver} from '@primevue/auto-import-resolver';

export default defineConfig({
    server: {
        port: 3000,
        host: process.env.VITE_HOST || 'localhost'
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/views/vue/main.js'],
            refresh: false,
        }),
        vue(),
        Components({
            resolvers: [
                PrimeVueResolver(),
            ]
        })
    ],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/views/vue', import.meta.url)),
            vue: 'vue/dist/vue.esm-bundler.js',
        }
    }
})