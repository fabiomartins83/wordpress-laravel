<?php
/**
 * Plugin Name: Test Stack Page (Laravel + Vue 3 + Bootstrap 5)
 * Description: Injeta dados do Acorn/Laravel e o bloco de teste apenas na página de teste.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('the_content', static function (string $content): string {
    if (!is_page('teste-laravel-vue-bootstrap') || !in_the_loop() || !is_main_query()) {
        return $content;
    }

    $acornVersion = function_exists('\Roots\app')
        ? \Roots\app()->version()
        : 'Acorn ativo (versão não exposta)';

    $payload = [
        'pageSlug'     => get_post_field('post_name', get_the_ID()),
        'activeTheme'  => wp_get_theme()->get('Name'),
        'acornVersion' => $acornVersion,
        'timestamp'    => current_time('mysql'),
    ];

    $jsonPayload = esc_attr(wp_json_encode($payload));

    $testMarkup = <<<HTML
<div class="container my-4" data-vue-stack-test>
  <div class="card shadow-sm border-primary">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <span>Laboratório: Laravel (Acorn) + Vue 3 + Bootstrap 5</span>
      <span class="badge bg-light text-primary">Tema: {$payload['activeTheme']}</span>
    </div>
    <div class="card-body">
      <p class="text-muted small mb-3">
        Acorn / Laravel: <strong>{$payload['acornVersion']}</strong> · Gerado em: <code>{$payload['timestamp']}</code>
      </p>

      <!-- Ponto de montagem Vue 3 -->
      <div id="vue-stack-playground" data-stack-payload="{$jsonPayload}">
        <div class="alert alert-secondary mb-0">
          Carregando componente Vue 3...
        </div>
      </div>
    </div>
  </div>
</div>
HTML;

    return $content . $testMarkup;
}, 20);