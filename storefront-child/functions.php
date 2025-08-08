<?php
// Подключение файлов с функционалом
require_once get_stylesheet_directory() . '/inc/cities-post-type.php';
require_once get_stylesheet_directory() . '/inc/countries-taxonomy.php';
require_once get_stylesheet_directory() . '/inc/cities-meta-box.php';
require_once get_stylesheet_directory() . '/inc/weather-widget.php';
require_once get_stylesheet_directory() . '/inc/cities-table-page.php';
require_once get_stylesheet_directory() . '/inc/ajax-search.php';

// Подключение стилей
function storefront_child_enqueue_styles() {
    wp_enqueue_style('storefront-child-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'storefront_child_enqueue_styles');
