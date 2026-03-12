<?php

add_action('after_setup_theme', function () {
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'insights_menu' => 'Insights Navigation',
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'picktan-insights-style',
        get_stylesheet_uri(),
        [],
        '1.1'
    );

    wp_enqueue_script(
        'picktan-insights-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.1',
        false
    );
});
