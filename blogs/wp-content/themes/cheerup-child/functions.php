<?php
/**
 * Functions for CheerUp Child Theme
 */

// Enqueue parent stylesheet
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('cheerup-style', get_template_directory_uri() . '/style.css');
}, 20);

// Optional: Register additional footer widget
function custom_footer_widgets() {
  register_sidebar([
    'name' => __('Footer 1', 'cheerup-child'),
    'id' => 'footer-1',
    'before_widget' => '<div class="widget %2$s">',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="widget-title">',
    'after_title' => '</h3>',
  ]);
}
add_action('widgets_init', 'custom_footer_widgets');
