<?php

declare(strict_types=1);

add_action('wp_enqueue_scripts', function (): void {
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();

    $manifest_path = $theme_dir . '/public/build/.vite/manifest.json';
    if (!file_exists($manifest_path)) {
        $manifest_path = $theme_dir . '/public/build/manifest.json';
    }

    if (!file_exists($manifest_path)) {
        return;
    }

    $manifest = json_decode((string) file_get_contents($manifest_path), true);
    if (!is_array($manifest)) {
        return;
    }

    $build_uri = $theme_uri . '/public/build/';

    if (!empty($manifest['resources/scss/app.scss']['file'])) {
        wp_enqueue_style(
            'libretheme-style',
            $build_uri . ltrim((string) $manifest['resources/scss/app.scss']['file'], '/'),
            [],
            null
        );
    }

    if (!empty($manifest['resources/js/app.js']['file'])) {
        wp_enqueue_script(
            'libretheme-app',
            $build_uri . ltrim((string) $manifest['resources/js/app.js']['file'], '/'),
            [],
            null,
            true
        );
    }
});

add_filter('script_loader_tag', function (string $tag, string $handle, string $src): string {
    if ($handle !== 'libretheme-app') {
        return $tag;
    }

    return sprintf(
        '<script type="module" src="%s" id="%s-js"></script>' . "\n",
        esc_url($src),
        esc_attr($handle)
    );
}, 10, 3);