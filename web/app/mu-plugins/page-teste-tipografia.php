<?php
/**
 * Plugin Name: Page Teste Tipografia
 * Description: Renderiza a view Blade do testador de tipografia na página teste-tipografia.
 */

use Illuminate\Support\Carbon;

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

    $dataHoraFormatada = function_exists('formatar_data_hora_sp')
        ? formatar_data_hora_sp()
        : '';

    return $content . \Roots\view('teste-tipografia', [
        'dataHoraFormatada' => $dataHoraFormatada,
    ])->render();
}, 20);

if (! function_exists('formatar_data_hora_sp')) {
    function formatar_data_hora_sp(?Carbon $agora = null): string
    {
        $dt = ($agora ?? Carbon::now('America/Sao_Paulo'))->copy()->timezone('America/Sao_Paulo');

        $diasSemana = [
            'Domingo',
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado',
        ];

        $meses = [
            1 => 'janeiro',
            2 => 'fevereiro',
            3 => 'março',
            4 => 'abril',
            5 => 'maio',
            6 => 'junho',
            7 => 'julho',
            8 => 'agosto',
            9 => 'setembro',
            10 => 'outubro',
            11 => 'novembro',
            12 => 'dezembro',
        ];

        return sprintf(
            '%s, %d de %s de %d. Hora atual (São Paulo - SP): %dh%s.',
            $diasSemana[$dt->dayOfWeek],
            $dt->day,
            $meses[$dt->month],
            $dt->year,
            $dt->hour,
            $dt->format('i')
        );
    }
}