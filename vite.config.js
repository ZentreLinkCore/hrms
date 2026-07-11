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
        host: process.env.VITE_HOST || 'localhost',
        watch: {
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