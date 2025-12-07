import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import path from "path";

export default defineConfig(({ command }) => ({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: [
                "resources/views/**",  // auto reload blade
                "resources/js/**",     // auto reload vue/js
                "resources/css/**",    // auto reload css
                "routes/**",           // reload on route changes
                "app/**",              // reload on php changes
            ],
            buildDirectory: "build",
        }),
        vue(),
    ],

    server: {
        host: "0.0.0.0",
        port: 5173,
        strictPort: true,
        hmr: {
            host: "localhost",
        },
        fs: {
            allow: [
                path.resolve(__dirname, "public"),
                path.resolve(__dirname, "resources"),
            ],
        },
    },

    build: {
        outDir: "public/build",
        emptyOutDir: true,
        manifest: "manifest.json",
        rollupOptions: {
            input: ["resources/css/app.css", "resources/js/app.js"],
        },
    },

    resolve: {
        alias: {
            "@": "/resources/js",
            vue: "vue/dist/vue.esm-bundler.js",
        },
    },
}));
