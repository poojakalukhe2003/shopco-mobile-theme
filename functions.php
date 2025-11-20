<?php
// functions.php (append this if file already exists)

// Helper: safe homepage ID getter used by several template parts
if ( ! function_exists( 'shopco_homepage_id' ) ) {
    function shopco_homepage_id() {
        $id = (int) get_option( 'page_on_front' );
        return $id ? $id : 0;
    }
}

// Theme setup: add image sizes used by templates
add_action( 'after_setup_theme', function() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'shopco-hero', 800, 1000, true );
    add_image_size( 'shopco-brand', 240, 80, false );
    add_image_size( 'shopco-product', 420, 420, true );
} );

// Enqueue stylesheet
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'shopco-style', get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );
} );