<?php
// Регистрация таксономии "Countries"
function register_countries_taxonomy() {
    register_taxonomy('country', 'city', [
        'label' => 'Countries',
        'hierarchical' => true,
        'public' => true,
        'show_ui' => true,
    ]);
}
add_action('init', 'register_countries_taxonomy');
