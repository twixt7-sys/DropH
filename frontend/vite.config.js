import { defineConfig, loadEnv } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const apiTarget = env.VITE_API_TARGET || 'http://127.0.0.1:8890';

    return {
        plugins: [vue(), tailwindcss()],
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./src', import.meta.url)),
            },
        },
        server: {
            host: '127.0.0.1',
            port: 5173,
            strictPort: true,
            hmr: { host: '127.0.0.1' },
            proxy: {
                '/api': { target: apiTarget, changeOrigin: true },
                '/sanctum': { target: apiTarget, changeOrigin: true },
            },
        },
    };
});
