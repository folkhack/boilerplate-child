<?php
/**
 * Boilerplate Child theme bootstrap.
 *
 * WordPress loads child theme functions before parent theme functions. This file
 * sets the child configuration first, then defines enqueue functions that let
 * the child theme use its own compiled dist bundle when present and fall back to
 * the parent theme's dist bundle during early setup.
 */

if( ! defined( 'ABSPATH' ) ) exit( 'No direct access allowed.' );

if( ! defined( 'BP_CONFIG_SET' ) ) {

    require get_stylesheet_directory() . '/config.php';
}

if( ! function_exists( 'bp_child_asset_exists' ) ) :
function bp_child_asset_exists( $relative_path ) {

    return file_exists( get_stylesheet_directory() . '/' . ltrim( $relative_path, '/' ) );
}
endif;

if( ! function_exists( 'bp_child_asset_uri_or_parent' ) ) :
function bp_child_asset_uri_or_parent( $relative_path ) {

    $relative_path = ltrim( $relative_path, '/' );

    if( bp_child_asset_exists( $relative_path ) ) {

        return get_stylesheet_directory_uri() . '/' . $relative_path;
    }

    return get_template_directory_uri() . '/' . $relative_path;
}
endif;

if( ! function_exists( 'bp_child_asset_version' ) ) :
function bp_child_asset_version() {

    return defined( 'BP_BUILD_VERSION' ) ? BP_BUILD_VERSION : wp_get_theme()->get( 'Version' );
}
endif;

//
// Front-end JS/CSS loading.
// - After the child is built, uses child dist/js/theme.js and dist/css/theme.css.
// - Before the child is built, falls back to the parent theme dist assets.
//
if( ! function_exists( '_bp_site_includes' ) ) :
function _bp_site_includes() {

    wp_register_script(
        'theme_js',
        bp_child_asset_uri_or_parent( 'dist/js/theme.js' ),
        [],
        bp_child_asset_version()
    );

    wp_add_inline_script(
        'theme_js',
        'window.BP_FANCYBOX_CONFIG = ' . wp_json_encode([
            'enabled' => defined( 'BP_FANCYBOX_ENABLED' ) ? (bool) BP_FANCYBOX_ENABLED : true,
        ]) . ';',
        'before'
    );

    wp_enqueue_script( 'theme_js' );

    wp_register_style(
        'theme_css',
        bp_child_asset_uri_or_parent( 'dist/css/theme.css' ),
        [],
        bp_child_asset_version(),
        'all'
    );

    wp_enqueue_style( 'theme_css' );
}

add_action( 'wp_enqueue_scripts', '_bp_site_includes', 0 );
endif;

//
// WordPress admin/login CSS loading.
//
if( ! function_exists( '_bp_admin_includes' ) ) :
function _bp_admin_includes() {

    wp_register_style(
        'bp_admin_css',
        bp_child_asset_uri_or_parent( 'dist/css/admin.css' ),
        [],
        bp_child_asset_version(),
        'all'
    );

    wp_enqueue_style( 'bp_admin_css' );
}

add_action( 'admin_enqueue_scripts', '_bp_admin_includes', 0 );
add_action( 'login_enqueue_scripts', '_bp_admin_includes', 0 );
endif;

//
// Block editor style support.
//
if( ! function_exists( '_bp_editor_style_support' ) ) :
function _bp_editor_style_support() {

    add_theme_support( 'editor-styles' );

    if( bp_child_asset_exists( 'dist/css/editor.css' ) ) {

        add_editor_style( 'dist/css/editor.css' );
        return;
    }

    add_editor_style( get_template_directory_uri() . '/dist/css/editor.css' );
}

add_action( 'after_setup_theme', '_bp_editor_style_support' );
endif;

if( ! function_exists( '_bp_block_editor_includes' ) ) :
function _bp_block_editor_includes() {

    wp_enqueue_style(
        'bp_editor_css',
        bp_child_asset_uri_or_parent( 'dist/css/editor.css' ),
        [],
        bp_child_asset_version(),
        'all'
    );
}

add_action( 'enqueue_block_editor_assets', '_bp_block_editor_includes', 0 );
endif;
