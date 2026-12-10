<?php
/**
 * Plugin Name: Test Font Stacks Shortcode
 * Description: Disponibiliza o shortcode [teste_fontes] para validar as classes CSS de fontes.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_shortcode('teste_fontes', static function (): string {
    $stacks = [
        'arial'           => 'Fonte sans-serif clássica (Arial / Liberation Sans / Arimo).',
        'verdana'         => 'Fonte sans-serif legível em tela (Verdana / Open Sans).',
        'calibri'         => 'Fonte humanista moderna (Calibri / Carlito).',
        'helvetica'       => 'Fonte editorial sans-serif (Helvetica Neue / Inter).',
        'times-new-roman' => 'Fonte	serifada tradicional (Times New Roman / Tinos).',
        'georgia'         => 'Fonte serifada para leitura longa (Georgia / Merriweather / Bitter).',
        'garamond'        => 'Fonte clássica de livros (Garamond / EB Garamond).',
        'courier-new'     => 'Fonte monoespaçada para código/dados (Courier New / Courier Prime).',
    ];

    $items = '';
    foreach ($stacks as $class => $description) {
        $items .= sprintf(
            '<div class="list-group-item %1$s"><strong>.%1$s</strong> — %2$s</div>',
            esc_attr($class),
            esc_html($description)
        );
    }

    return '<div class="my-4 p-4 border rounded bg-light">'
        . '<h3 class="h5 mb-3">Fontes tipográficas carregadas: </h3>'
        . '<div class="list-group">' . $items . '</div>'
        . '</div>';
});