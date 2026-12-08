<?php
/**
 * Funções e enqueue de assets do tema LibreTheme.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Localiza o arquivo de manifesto gerado pelo Vite.
 */
function libretheme_get_vite_manifest(): array
{
    $dist_dir = get_stylesheet_directory() . '/dist';
    $candidates = [
        $dist_dir . '/.vite/manifest.json',
        $dist_dir . '/manifest.json',
    ];

    foreach ($candidates as $path) {
        if (is_readable($path)) {
            $decoded = json_decode((string) file_get_contents($path), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
    }

    return [];
}

/**
 * Garante que o script principal do Vite seja carregado como ES module.
 */
function libretheme_script_type_module(string $tag, string $handle, string $src): string
{
    if ($handle === 'libretheme-main') {
        return sprintf(
            '<script type="module" src="%s" id="%s-js"></script>' . "\n",
            esc_url($src),
            esc_attr($handle)
        );
    }

    return $tag;
}
add_filter('script_loader_tag', 'libretheme_script_type_module', 10, 3);

/**
 * Enfileira estilos (Bootstrap 5 + Sass) e scripts (Vue 3) compilados pelo Vite.
 */
function libretheme_enqueue_assets(): void
{
    $manifest = libretheme_get_vite_manifest();
    $dist_uri = get_stylesheet_directory_uri() . '/dist';
    $dist_dir = get_stylesheet_directory() . '/dist';

    if (empty($manifest)) {
        return;
    }

    // Enfileira o bundle de estilos
    if (!empty($manifest['src/scss/main.scss']['file'])) {
        $css_rel = ltrim($manifest['src/scss/main.scss']['file'], '/');
        $css_file = $dist_dir . '/' . $css_rel;
        $css_ver = file_exists($css_file) ? (string) filemtime($css_file) : '1.0.0';

        wp_enqueue_style(
            'libretheme-styles',
            $dist_uri . '/' . $css_rel,
            [],
            $css_ver
        );
    }

    // Enfileira o bundle JavaScript (Vue 3)
    if (!empty($manifest['src/js/main.js']['file'])) {
        $js_rel = ltrim($manifest['src/js/main.js']['file'], '/');
        $js_file = $dist_dir . '/' . $js_rel;
        $js_ver = file_exists($js_file) ? (string) filemtime($js_file) : '1.0.0';

        wp_enqueue_script(
            'libretheme-main',
            $dist_uri . '/' . $js_rel,
            [],
            $js_ver,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'libretheme_enqueue_assets');