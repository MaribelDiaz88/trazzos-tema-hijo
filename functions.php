<?php
/**
 * Funciones del Tema Hijo TRAZZOS
 */

// 1. Cargar Estilos (CSS)
function trazzos_hijo_estilos() {
    // Cargar el CSS del tema padre
    wp_enqueue_style('trazzos-padre', get_template_directory_uri() . '/style.css');
    
    // Cargar el CSS del tema hijo
    wp_enqueue_style('trazzos-hijo', get_stylesheet_directory_uri() . '/style.css', array('trazzos-padre'), '1.0');
}
add_action('wp_enqueue_scripts', 'trazzos_hijo_estilos');

// 2. Cargar JavaScript (JS)
function trazzos_hijo_scripts() {
    // Cargar el script.js del tema padre (donde está tu código del menú y formulario)
    wp_enqueue_script('trazzos-script', get_template_directory_uri() . '/assets/js/script.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'trazzos_hijo_scripts');