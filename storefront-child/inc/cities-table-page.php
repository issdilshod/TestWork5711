<?php
// Создание кастомного шаблона страницы
function cities_table_template($template) {
    if (is_page('cities-table')) {
        return get_stylesheet_directory() . '/cities-template.php';
    }
    return $template;
}
add_filter('template_include', 'cities_table_template');
