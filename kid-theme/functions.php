<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function kid_theme_enqueue_styles() {
    wp_enqueue_style(
        'kid-theme-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );
}

add_action( 'wp_enqueue_scripts', 'kid_theme_enqueue_styles' );
