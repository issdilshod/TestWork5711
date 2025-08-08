<?php
add_action('wp_ajax_search_cities', 'ajax_search_cities');
add_action('wp_ajax_nopriv_search_cities', 'ajax_search_cities');

function ajax_search_cities() {
    global $wpdb;
    $query = sanitize_text_field($_POST['q']);

    $results = $wpdb->get_results($wpdb->prepare(
        "SELECT p.ID, p.post_title AS city, t.name AS country, pm_lat.meta_value AS lat, pm_lon.meta_value AS lon
        FROM {$wpdb->prefix}posts p
        LEFT JOIN {$wpdb->prefix}term_relationships tr ON p.ID = tr.object_id
        LEFT JOIN {$wpdb->prefix}term_taxonomy tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
        LEFT JOIN {$wpdb->prefix}terms t ON tt.term_id = t.term_id
        LEFT JOIN {$wpdb->prefix}postmeta pm_lat ON p.ID = pm_lat.post_id AND pm_lat.meta_key = 'latitude'
        LEFT JOIN {$wpdb->prefix}postmeta pm_lon ON p.ID = pm_lon.post_id AND pm_lon.meta_key = 'longitude'
        WHERE p.post_type = 'city' AND p.post_status = 'publish' AND p.post_title LIKE %s",
        '%' . $wpdb->esc_like($query) . '%'
    ));

    $api_key = 'api_key'; // TODO: Поменять на ключ из конфига
    $data = [];

    foreach ($results as $row) {
        $weather = wp_remote_get("https://api.openweathermap.org/data/2.5/weather?lat={$row->lat}&lon={$row->lon}&units=metric&appid={$api_key}");
        $temp = json_decode(wp_remote_retrieve_body($weather))->main->temp ?? 'N/A';

        $data[] = [
            'country' => $row->country,
            'city'    => $row->city,
            'temp'    => $temp,
        ];
    }

    wp_send_json($data);
}
