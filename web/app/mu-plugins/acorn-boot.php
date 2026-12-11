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

    try {
        $alreadyBooted = function_exists('app') && app()->bound('app');

        if (!$alreadyBooted) {
            \Roots\Acorn\Application::configure(dirname(__DIR__, 3))
                ->withProviders([
                    // Adicione aqui Service Providers customizados do Laravel, se houver
                ])
                ->boot();
        }
    } catch (\Throwable $e) {
        if (function_exists('error_log')) {
            error_log('[acorn-boot] Falha ao inicializar o Acorn: ' . $e->getMessage());
        }
    }
}, 5);