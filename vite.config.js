import { defineConfig } from 'vite'
import { fileURLToPath, URL } from 'url'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    server: {
        port: 3000,
        host: process.env.VITE_HOST || 'localhost'
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/views/vue/main.js'],
            refresh: true,
        }),
        vue(),
    ],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/views/vue', import.meta.url))
        }
    }
})