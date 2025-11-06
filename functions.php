<?php
// Enqueue styles and scripts
function compliance_theme_scripts() {
    wp_enqueue_style('compliance-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'compliance_theme_scripts');

// Theme support
function compliance_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'compliance_theme_setup');

// Register navigation menus
function compliance_register_menus() {
    register_nav_menus(array(
        'primary' => 'Primary Menu',
        'mobile' => 'Mobile Menu'
    ));
}
add_action('init', 'compliance_register_menus');
?>