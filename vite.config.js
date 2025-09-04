export default defineConfig({
    base: '/',   // 👈 no /build/
    server: {
        port: 3000,
        host: process.env.VITE_HOST || 'localhost'
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/views/web/main.js'],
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
            '@': fileURLToPath(new URL('./resources/views/web', import.meta.url)),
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
        outDir: 'public/build', // still fine, build files go here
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