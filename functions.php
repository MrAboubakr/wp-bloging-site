<?php
/**
 * Theme functions and definitions
 */

if ( ! function_exists( 'wp_bloging_site_setup' ) ) :
    function wp_bloging_site_setup() {
        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        // Let WordPress manage the document title.
        add_theme_support( 'title-tag' );

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support( 'post-thumbnails' );

        // Add support for core custom logo.
        add_theme_support( 'custom-logo', array(
            'height'      => 250,
            'width'       => 250,
            'flex-width'  => true,
            'flex-height' => true,
        ) );
        
        // Add support for Elementor full-width layouts
        add_theme_support( 'align-wide' );
    }
endif;
add_action( 'after_setup_theme', 'wp_bloging_site_setup' );

/**
 * Enqueue scripts and styles.
 */
function wp_bloging_site_scripts() {
    wp_enqueue_style( 'wp-bloging-site-style', get_stylesheet_uri(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'wp_bloging_site_scripts' );

// Include custom post types and dynamic Elementor shortcodes
require_once get_template_directory() . '/inc/custom-post-types.php';
require_once get_template_directory() . '/inc/elementor-shortcodes.php';
