<?php
/**
 * Starter Block Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Set up theme features and editor styles.
 */
function starter_block_theme_setup() {
    add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'starter_block_theme_setup' );

/**
 * Enqueue the frontend stylesheet.
 */
function starter_block_theme_enqueue_assets() {
    $css_path = get_theme_file_path( 'assets/css/main.css' );

    wp_enqueue_style(
        'starter-block-theme',
        get_theme_file_uri( 'assets/css/main.css' ),
        array(),
        file_exists( $css_path ) ? (string) filemtime( $css_path ) : wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'starter_block_theme_enqueue_assets' );
