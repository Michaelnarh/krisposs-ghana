import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";

// Recommended Vite config for Laravel + Vue (Render/Prod Safe)
export default defineConfig(({ command }) => ({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
        vue(),
    ],

    // For local dev server (php artisan serve + npm run dev)
    server: {
        host: "0.0.0.0", // allow connections from Docker
        port: 5173,
        strictPort: true,
        hmr: {
            host: "localhost", // or your LAN IP if testing on mobile
        },
    },

    // Ensure build paths are correct for Render production
    build: {
        outDir: "public/build",
        manifest: true,
        emptyOutDir: true,
        rollupOptions: {
            input: ["resources/css/app.css", "resources/js/app.js"],
        },
    },

    // Avoids issues with resolving Vue in Docker
    resolve: {
        alias: {
            vue: "vue/dist/vue.esm-bundler.js",
        },
    },
}));
