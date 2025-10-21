import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import path from "path";

export default defineConfig(({ command }) => ({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
            buildDirectory: "build",
        }),
        vue(),
    ],

    build: {
        manifest: true,
        outDir: "public/build",
        emptyOutDir: true,
    },

    // ✅ Local dev server configuration (Laravel + Docker + public/)
    server: {
        host: "0.0.0.0", // allow access from container or LAN
        port: 5173,
        strictPort: true,
        hmr: {
            host: "localhost", // or your machine IP if testing on LAN/mobile
        },
        // 👇 allow Vite to serve assets from Laravel's public folder
        fs: {
            allow: [
                path.resolve(__dirname, "public"),
                path.resolve(__dirname, "resources"),
            ],
        },
    },

    // ✅ Production build for Render
    build: {
        outDir: "public/build",
        manifest: true,
        emptyOutDir: true,
        rollupOptions: {
            input: ["resources/css/app.css", "resources/js/app.js"],
        },
    },

    // ✅ Resolve aliases
    resolve: {
        alias: {
            "@": "/resources/js",
            vue: "vue/dist/vue.esm-bundler.js",
        },
    },

    // ✅ Public directory explicitly set (optional but safe)
    publicDir: "public",
}));
