<?php
// Регистрация кастомного типа записи "Cities"
function register_cities_post_type() {
    register_post_type('city', [
        'labels' => [
            'name' => 'Cities',
            'singular_name' => 'City',
        ],
        'public' => true,
        'has_archive' => true,
        'supports' => ['title'],
        'menu_icon' => 'dashicons-location-alt',
    ]);
}
add_action('init', 'register_cities_post_type');
