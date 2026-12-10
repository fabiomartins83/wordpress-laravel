<?php
/**
 * Plugin Name: Page Teste Tipografia
 * Description: Renderiza a view Blade do testador de tipografia na página teste-tipografia.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('the_content', static function (string $content): string {
    if (!is_page('teste-tipografia') || !in_the_loop() || !is_main_query()) {
        return $content;
    }

    if (!function_exists('\Roots\app') || !function_exists('\Roots\view')) {
        return $content . '<div class="alert alert-danger">Roots Acorn não está inicializado.</div>';
    }

    if (function_exists('global_blade_set_app_namespace')) {
        global_blade_set_app_namespace(\Roots\app(), 'App\\');
    }

    return $content . \Roots\view('teste-tipografia')->render();
}, 20);