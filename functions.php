<?php

function my_enqueue_styles() {
  wp_enqueue_style(
    'cocoro-style',
    get_stylesheet_uri(),
    array(),
    filemtime(get_theme_file_path('style.css'))
  );
}

add_action('wp_enqueue_scripts', 'my_enqueue_styles');