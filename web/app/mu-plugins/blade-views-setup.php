<?php
/**
 * Plugin Name: Global Blade Views Setup
 * Description: Define o namespace da instância Acorn, registra diretório global de views Blade e habilita a extensão .blade.php.
 */

if (!defined('ABSPATH')) {
    exit;
}

function global_blade_set_app_namespace($app, string $namespace = 'App\\'): void
{
    if (is_object($app) && method_exists($app, 'useNamespace')) {
        $app->useNamespace($namespace);
    }
}

add_action('after_setup_theme', static function (): void {
    if (!function_exists('\Roots\app')) {
        return;
    }

    $app = \Roots\app();
    global_blade_set_app_namespace($app, 'App\\');

    $bladeDir = WP_CONTENT_DIR . '/views-blade';
    $compiledDir = WP_CONTENT_DIR . '/cache/blade';

    if (!is_dir($bladeDir)) {
        wp_mkdir_p($bladeDir);
    }

    if (!is_dir($compiledDir)) {
        wp_mkdir_p($compiledDir);
    }

    if ($app->bound('config')) {
        $config = $app->make('config');
        if (!$config->get('view.compiled')) {
            $config->set('view.compiled', $compiledDir);
        }
    }

    if ($app->bound('view')) {
        $viewFactory = $app->make('view');

        // Registra o diretório global e garante o mapeamento da extensão .blade.php
        $viewFactory->addLocation($bladeDir);
        $viewFactory->addExtension('blade.php', 'blade');
    } elseif ($app->bound('view.finder')) {
        $finder = $app->make('view.finder');
        $finder->addLocation($bladeDir);
        $finder->addExtension('blade.php');
    }
}, 5);