<?php
/**
 * Plugin Name: Global Frontend Assets (Vue 3 + Bootstrap 5 + Font Stacks)
 * Description: Enfileira os bundles compilados pelo Vite (CSS com Bootstrap 5 e Font Stacks + JS do Vue 3) para qualquer tema ativo.
 */

if (!defined('ABSPATH')) {
    exit;
}

function global_frontend_get_manifest(): array
{
    $dist_dir = WP_CONTENT_DIR . '/assets-dist';
    $candidates = [
        $dist_dir . '/.vite/manifest.json',
        $dist_dir . '/manifest.json',
    ];

    foreach ($candidates as $path) {
        if (is_readable($path)) {
            $data = json_decode((string) file_get_contents($path), true);
            if (is_array($data)) {
                return $data;
            }
        }
    }

    return [];
}

function global_frontend_find_fallback_css(string $dist_dir): ?string
{
    if (!is_dir($dist_dir)) {
        return null;
    }

    $css_files = glob($dist_dir . '/*.css') ?: [];
    if (empty($css_files)) {
        return null;
    }

    foreach ($css_files as $file) {
        if (stripos(basename($file), 'main') !== false) {
            return basename($file);
        }
    }

    return basename($css_files[0]);
}

add_filter('script_loader_tag', static function (string $tag, string $handle, string $src): string {
    if ($handle === 'global-vue-bootstrap-js') {
        return sprintf(
            '<script type="module" src="%s" id="%s-js"></script>' . "\n",
            esc_url($src),
            esc_attr($handle)
        );
    }

    return $tag;
}, 10, 3);

add_action('wp_enqueue_scripts', static function (): void {
    if (is_admin()) {
        return;
    }

    if (apply_filters('global_frontend_disable_assets', false)) {
        return;
    }

    $dist_dir = WP_CONTENT_DIR . '/assets-dist';
    $dist_uri = content_url('assets-dist');

    if (!is_dir($dist_dir)) {
        return;
    }

    $manifest = global_frontend_get_manifest();
    $css_rel = null;

    if (!empty($manifest['src/scss/main.scss']['file'])) {
        $css_rel = ltrim((string) $manifest['src/scss/main.scss']['file'], '/');
    } elseif (!empty($manifest['src/js/main.js']['css']) && is_array($manifest['src/js/main.js']['css']) && !empty($manifest['src/js/main.js']['css'][0])) {
        // Caso o Vite embuta o CSS do main.js no manifest sob css[]
        $css_rel = ltrim((string) $manifest['src/js/main.js']['css'][0], '/');
    } else {
        $css_rel = global_frontend_find_fallback_css($dist_dir);
    }

    if ($css_rel !== null) {
        $css_path = $dist_dir . '/' . $css_rel;
        $css_ver = file_exists($css_path) ? (string) filemtime($css_path) : '1.0.0';

        wp_enqueue_style(
            'global-vue-bootstrap-css',
            $dist_uri . '/' . $css_rel,
            [],
            $css_ver
        );
    }

    if (!empty($manifest['src/js/main.js']['file'])) {
        $js_rel = ltrim((string) $manifest['src/js/main.js']['file'], '/');
        $js_path = $dist_dir . '/' . $js_rel;
        $js_ver = file_exists($js_path) ? (string) filemtime($js_path) : '1.0.0';

        wp_enqueue_script(
            'global-vue-bootstrap-js',
            $dist_uri . '/' . $js_rel,
            [],
            $js_ver,
            true
        );
    }
}, 20);