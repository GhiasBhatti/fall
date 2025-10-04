<?php
if (!defined('ABSPATH')) exit;

function fallimo_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('elementor');
    register_nav_menus(array('primary' => 'Primary Menu'));
}
add_action('after_setup_theme', 'fallimo_theme_setup');

function fallimo_enqueue_assets() {
    wp_enqueue_style('fallimo-style', get_stylesheet_uri(), array(), '4.0.0');
    wp_enqueue_style('fallimo-header-footer', get_template_directory_uri() . '/assets/header-footer.css', array(), '4.0.0');
}
add_action('wp_enqueue_scripts', 'fallimo_enqueue_assets');
