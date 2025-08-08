<?php
// Метабокс для широты и долготы
function cities_add_meta_boxes() {
    add_meta_box('city_location', 'City Location', 'cities_location_callback', 'city', 'normal', 'high');
}
add_action('add_meta_boxes', 'cities_add_meta_boxes');

function cities_location_callback($post) {
    $latitude = get_post_meta($post->ID, 'latitude', true);
    $longitude = get_post_meta($post->ID, 'longitude', true);
    ?>
    <label>Latitude: <input type="text" name="latitude" value="<?= esc_attr($latitude); ?>"></label><br>
    <label>Longitude: <input type="text" name="longitude" value="<?= esc_attr($longitude); ?>"></label>
    <?php
}

function cities_save_meta_box_data($post_id) {
    if (array_key_exists('latitude', $_POST)) {
        update_post_meta($post_id, 'latitude', sanitize_text_field($_POST['latitude']));
    }
    if (array_key_exists('longitude', $_POST)) {
        update_post_meta($post_id, 'longitude', sanitize_text_field($_POST['longitude']));
    }
}
add_action('save_post', 'cities_save_meta_box_data');
