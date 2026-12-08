<?php
/**
 * Plugin Name: Acorn Global Bootstrap
 * Description: Inicializa o container do Roots Acorn para qualquer tema ativo.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', static function (): void {
    if (!class_exists(\Roots\Acorn\Application::class)) {
        return;
    }

    if (!function_exists('app') || !app()->bound('app')) {
        \Roots\Acorn\Application::configure(dirname(__DIR__, 3))
            ->withProviders([
                // Adicione aqui Service Providers customizados do Laravel, se houver
            ])
            ->boot();
    }
}, 5);