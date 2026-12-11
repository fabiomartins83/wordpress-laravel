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

function global_blade_ensure_directory(string $dir): bool
{
    if (is_dir($dir)) {
        return is_writable($dir);
    }

    if (!function_exists('wp_mkdir_p')) {
        return false;
    }

    return wp_mkdir_p($dir) && is_dir($dir);
}

function global_blade_resolve_acorn_app()
{
    if (function_exists('\Roots\app')) {
        $app = \Roots\app();
        if (is_object($app)) {
            return $app;
        }
    }

    if (function_exists('app') && app()->bound('app')) {
        $app = app();
        if (is_object($app)) {
            return $app;
        }
    }

    return null;
}

add_action('after_setup_theme', static function (): void {
    if (!class_exists(\Roots\Acorn\Application::class)) {
        return;
    }

    try {
        $app = global_blade_resolve_acorn_app();
        if ($app === null) {
            return;
        }

        global_blade_set_app_namespace($app, 'App\\');

        $baseContentDir = defined('WP_CONTENT_DIR') ? WP_CONTENT_DIR : dirname(__DIR__);
        $bladeDir = $baseContentDir . '/views-blade';
        $compiledDir = $baseContentDir . '/cache/blade';

        $bladeReady = global_blade_ensure_directory($bladeDir);
        $compiledReady = global_blade_ensure_directory($compiledDir);

        if ($compiledReady && method_exists($app, 'bound') && $app->bound('config')) {
            $config = $app->make('config');
            if (is_object($config) && method_exists($config, 'get') && method_exists($config, 'set')) {
                if (!$config->get('view.compiled')) {
                    $config->set('view.compiled', $compiledDir);
                }
            }
        }

        if ($bladeReady && method_exists($app, 'bound')) {
            if ($app->bound('view')) {
                $viewFactory = $app->make('view');
                if (is_object($viewFactory)) {
                    if (method_exists($viewFactory, 'addLocation')) {
                        $viewFactory->addLocation($bladeDir);
                    }
                    if (method_exists($viewFactory, 'addExtension')) {
                        $viewFactory->addExtension('blade.php', 'blade');
                    }
                }
            } elseif ($app->bound('view.finder')) {
                $finder = $app->make('view.finder');
                if (is_object($finder)) {
                    if (method_exists($finder, 'addLocation')) {
                        $finder->addLocation($bladeDir);
                    }
                    if (method_exists($finder, 'addExtension')) {
                        $finder->addExtension('blade.php');
                    }
                }
            }
        }
    } catch (\Throwable $e) {
        if (function_exists('error_log')) {
            error_log('[blade-views-setup] Falha ao configurar views Blade: ' . $e->getMessage());
        }
    }
}, 10);