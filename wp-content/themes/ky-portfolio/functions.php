<?php

function ky_portfolio_enqueue_styles() {
    wp_enqueue_style(
        'ky-portfolio-style',
        get_stylesheet_uri()
    );
}

add_action( 'wp_enqueue_scripts', 'ky_portfolio_enqueue_styles' );