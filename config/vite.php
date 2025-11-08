<?php

/**
 * Vite helper configuration for Laravel + Vue + Inertia
 * Optimized for both local dev (vite dev server) and production (Render/Docker)
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Dev Server URL
    |--------------------------------------------------------------------------
    |
    | The Vite dev server runs locally when using `npm run dev`.
    | On Render or in production, this is ignored since assets
    | are already built and served from /public/build.
    |
    */
    'dev_server_url' => env('VITE_DEV_SERVER_URL', 'http://localhost:5173'),

    /*
    |--------------------------------------------------------------------------
    | Manifest Path
    |--------------------------------------------------------------------------
    |
    | The path to the Vite manifest file. This is generated when you run
    | `npm run build`. Ensure your Dockerfile copies this folder.
    |
    */
    'manifest_path' => public_path('build/manifest.json'),

    /*
    |--------------------------------------------------------------------------
    | Detect environment automatically
    |--------------------------------------------------------------------------
    |
    | This helper function determines whether to use the dev server
    | or the compiled assets. In Render deployments, the dev server
    | is never used — only the built manifest.
    |
    */
    'is_dev' => function (): bool {
        return app()->environment('local') &&
               file_exists(base_path('vite.config.js')) &&
               @fsockopen('localhost', 5173);
    },

    /*
    |--------------------------------------------------------------------------
    | Entry Point Resolver
    |--------------------------------------------------------------------------
    |
    | Helper to include the correct <script> and <link> tags based on environment.
    | Example usage in a Blade file:
    |
    |   {!! vite('resources/js/app.js') !!}
    |
    */
    'vite' => function (string $entry): string {
        $manifestPath = public_path('build/manifest.json');
        $devUrl = env('VITE_DEV_SERVER_URL', 'http://localhost:5173');

        // If dev server is running, load directly from it
        $fp = @fsockopen('localhost', 5173);
        if ($fp) {
            fclose($fp);
            return sprintf(
                '<script type="module" src="%s/@vite/client"></script>' . "\n" .
                '<script type="module" src="%s/%s"></script>',
                $devUrl,
                $devUrl,
                ltrim($entry, '/')
            );
        }

        // Otherwise, use built manifest (production)
        if (!file_exists($manifestPath)) {
            return "<!-- Vite manifest not found: run npm run build -->";
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (!isset($manifest[$entry])) {
            return "<!-- Entry {$entry} not found in Vite manifest -->";
        }

        $tags = '';
        $entryData = $manifest[$entry];

        // Include CSS files
        if (!empty($entryData['css'])) {
            foreach ($entryData['css'] as $css) {
                $tags .= '<link rel="stylesheet" href="/build/' . htmlspecialchars($css) . '">' . "\n";
            }
        }

        // Include JS
        $tags .= '<script type="module" src="/build/' . htmlspecialchars($entryData['file']) . '"></script>' . "\n";

        return $tags;
    },
];
