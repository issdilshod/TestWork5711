<?php
// Виджет погоды
class Weather_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct('weather_widget', 'City Weather Widget');
    }

    public function widget($args, $instance) {
        $city_id = $instance['city_id'] ?? '';
        if (!$city_id) return;

        $city = get_post($city_id);
        $lat = get_post_meta($city_id, 'latitude', true);
        $lon = get_post_meta($city_id, 'longitude', true);

        // Получение погоды через OpenWeatherMap
        $api_key = 'api_key'; // TODO: Поменять на ключ из конфига
        $response = wp_remote_get("https://api.openweathermap.org/data/2.5/weather?lat={$lat}&lon={$lon}&units=metric&appid={$api_key}");
        $weather = json_decode(wp_remote_retrieve_body($response));

        $temp = $weather->main->temp ?? 'N/A';

        echo $args['before_widget'];
        echo "<p><strong>{$city->post_title}</strong><br>Temperature: {$temp}°C</p>";
        echo $args['after_widget'];
    }

    public function form($instance) {
        $selected = $instance['city_id'] ?? '';
        $cities = get_posts(['post_type' => 'city', 'numberposts' => -1]);
        ?>
        <label for="<?= $this->get_field_id('city_id'); ?>">Select City:</label>
        <select name="<?= $this->get_field_name('city_id'); ?>" id="<?= $this->get_field_id('city_id'); ?>">
            <?php foreach ($cities as $city): ?>
                <option value="<?= $city->ID; ?>" <?= selected($selected, $city->ID); ?>><?= $city->post_title; ?></option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    public function update($new, $old) {
        return ['city_id' => sanitize_text_field($new['city_id'])];
    }
}
add_action('widgets_init', fn() => register_widget('Weather_Widget'));
