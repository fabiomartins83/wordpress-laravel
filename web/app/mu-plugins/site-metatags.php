<?php
/**
 * Plugin Name: Global Meta Tags
 * Description: Injeta meta tags personalizadas no <head> de todas as páginas em qualquer tema.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', static function (): void {
    // Evita injetar em feeds ou requisições REST se não fizer sentido
    if (is_feed()) {
        return;
    }

    // Exemplo — substitua pelas meta tags desejadas:
    // echo '<meta name="theme-color" content="#0d6efd">' . "\n";
    echo '<meta name="author" content="Fábio Martins">' . "\n";;
    echo '<meta name="description" content="Site Wordpress + Laravel + Vue.js">' . "\n";;
    echo '<meta name="author" content="Fábio de Almeida Martins">' . "\n";;
    echo '<link rel="shortcut icon" href="./img/favicon.ico" type="image/x-icon">' . "\n";;

}, 1);