import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true,
        }),
        
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
  server: {
    host: '0.0.0.0',
    port: 5173,
    https: true,
    cors: {
      origin: 'https://zzn2158r-8000.uks1.devtunnels.ms',
      credentials: true
    },
    hmr: {
      host: 'zzn2158r-5173.uks1.devtunnels.ms',
      protocol: 'wss'
    },
    // Add strict port binding
    strictPort: true,
  },
  // Ensure base path is correct
  base: '/',
});
