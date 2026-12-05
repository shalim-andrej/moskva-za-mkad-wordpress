<?php
if (!defined('ABSPATH')) { exit; }
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', array('style', 'script'));
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('mkad-journal', get_stylesheet_uri(), array(), '1.8.0');
    wp_enqueue_script('mkad-journal', get_template_directory_uri() . '/assets/site.js', array(), '1.8.0', true);
});
add_filter('pre_get_document_title', function () {
    return 'Москва за МКАД — выходные ближе, чем кажется';
});
function mkad_sanitize_max($value) {
    $url = esc_url_raw($value, array('https'));
    $host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
    return ($host === 'max.ru' || $host === 'www.max.ru') ? $url : 'https://max.ru/id591002056026_biz2';
}
add_action('customize_register', function ($c) {
    $c->add_section('mkad_channel', array('title' => 'Москва за МКАД: канал', 'priority' => 30));
    $c->add_setting('mkad_max_url', array('default' => 'https://max.ru/id591002056026_biz2', 'sanitize_callback' => 'mkad_sanitize_max'));
    $c->add_control('mkad_max_url', array('section' => 'mkad_channel', 'label' => 'HTTPS-ссылка на MAX', 'type' => 'url'));
});
