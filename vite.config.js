import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import { fileURLToPath } from "node:url";
import path from "path";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: [
                "resources/views/**",
                "app/Http/Controllers/**",
                "routes/**",
            ],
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
    resolve: {
        alias: {
            "@": path.resolve(__dirname, "resources/js"),
            ziggy: fileURLToPath(
                new URL(
                    "vendor/tightenco/ziggy/dist/vue.es.js",
                    import.meta.url
                )
            ),
            vue: "vue/dist/vue.esm-bundler.js",
        },
        extensions: [".js", ".vue", ".json"],
    },
    server: {
        host: "0.0.0.0",
        port: 5173,
        strictPort: true,
        hmr: {
            host: "localhost",
        },
        proxy: {
            // Add your proxy configuration if needed
        },
        watch: {
            usePolling: true,
        },
    },
    build: {
        manifest: true, // Enable Vite build manifest
        rollupOptions: {
            output: {
                entryFileNames: `assets/[name]-[hash].js`,
                chunkFileNames: `assets/[name]-[hash].js`,
                assetFileNames: (assetInfo) => {
                    const info = assetInfo.name.split(".");
                    const ext = info[info.length - 1];
                    if (/\.(css|scss|sass|less|styl)$/.test(assetInfo.name)) {
                        return `assets/[name]-[hash].${ext}`;
                    }
                    return `assets/[name]-[hash].${ext}`;
                },
            },
        },
        // Generate source maps for better debugging
        sourcemap: process.env.NODE_ENV !== "production",
    },
    // Clear screen on build
    clearScreen: false,
});
