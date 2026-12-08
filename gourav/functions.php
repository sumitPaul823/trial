<?php
/**
 * Gourav functions.
 *
 * @package Gourav
 */

defined( 'ABSPATH' ) || exit;

define( 'GOURAV_VERSION', '1.0.0' );

require_once get_theme_file_path( 'inc/helpers.php' );
require_once get_theme_file_path( 'inc/demo-content.php' );
require_once get_theme_file_path( 'inc/acf-fields.php' );

/**
 * Theme setup.
 */
function gourav_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'gourav' ),
		)
	);
}
add_action( 'after_setup_theme', 'gourav_setup' );

/**
 * Front-end assets.
 */
function gourav_scripts() {
	wp_enqueue_style(
		'gourav-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'gourav-style', get_stylesheet_uri(), array(), GOURAV_VERSION );
	wp_enqueue_style(
		'gourav-main',
		get_theme_file_uri( 'assets/css/main.css' ),
		array( 'gourav-style', 'gourav-fonts' ),
		GOURAV_VERSION . '.' . (int) @filemtime( get_theme_file_path( 'assets/css/main.css' ) ) // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	);
	wp_enqueue_script(
		'gourav-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		GOURAV_VERSION . '.' . (int) @filemtime( get_theme_file_path( 'assets/js/main.js' ) ), // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'gourav_scripts' );

/**
 * Flag that JavaScript is available so reveal animations only hide content when they can run.
 */
function gourav_js_flag() {
	echo "<script>document.documentElement.classList.add('g-js');</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'gourav_js_flag', 1 );

/**
 * Body classes.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function gourav_body_classes( $classes ) {
	$classes[] = 'gourav';
	if ( is_front_page() ) {
		$classes[] = 'g-front';
	}
	return $classes;
}
add_filter( 'body_class', 'gourav_body_classes' );

/* ───────────────────────────────────────────────────────────────────────────
   Gutenberg integration — sync design tokens from theme.css.
   theme.css's @theme block is the single source of truth for the editor palette.
   ─────────────────────────────────────────────────────────────────────────── */

/**
 * Register the editor palette and font sizes from theme.css.
 */
function gourav_editor_tokens() {
	$css_path = get_stylesheet_directory() . '/theme.css';
	if ( ! file_exists( $css_path ) ) {
		return;
	}
	$css = file_get_contents( $css_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( false === $css || ! preg_match( '/@theme\s*\{([\s\S]+?)\}/', $css, $m ) ) {
		return;
	}
	$body = $m[1];

	$palette = array();
	if ( preg_match_all( '/--color-([a-z0-9_-]+?)\s*:\s*([^;]+);/i', $body, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $match ) {
			if ( preg_match( '/-\d+$/', $match[1] ) ) {
				continue;
			}
			$palette[] = array(
				'slug'  => $match[1],
				'name'  => ucwords( str_replace( '-', ' ', $match[1] ) ),
				'color' => trim( $match[2] ),
			);
		}
	}
	if ( $palette ) {
		add_theme_support( 'editor-color-palette', $palette );
	}

	$sizes = array();
	if ( preg_match_all( '/--text-([a-z0-9_-]+)\s*:\s*([^;]+);/i', $body, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $match ) {
			$sizes[] = array(
				'slug' => $match[1],
				'name' => strtoupper( $match[1] ),
				'size' => trim( $match[2] ),
			);
		}
	}
	if ( $sizes ) {
		add_theme_support( 'editor-font-sizes', $sizes );
	}

	add_editor_style( 'editor.css' );
	add_theme_support( 'disable-custom-colors' );
}
add_action( 'after_setup_theme', 'gourav_editor_tokens', 20 );

/* ───────────────────────────────────────────────────────────────────────────
   Home + Blog pages on first activation (skipped if a static front page
   is already configured), then seed the editable homepage content.
   ─────────────────────────────────────────────────────────────────────────── */

/**
 * Create Home and Blog pages and point WordPress at them.
 */
function gourav_setup_pages() {
	if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
		gourav_seed_home();
		return;
	}

	$home    = get_page_by_path( 'home' );
	$home_id = $home ? (int) $home->ID : wp_insert_post(
		array(
			'post_title'  => 'Home',
			'post_name'   => 'home',
			'post_status' => 'publish',
			'post_type'   => 'page',
		)
	);

	$blog    = get_page_by_path( 'blog' );
	$blog_id = $blog ? (int) $blog->ID : wp_insert_post(
		array(
			'post_title'  => 'Blog',
			'post_name'   => 'blog',
			'post_status' => 'publish',
			'post_type'   => 'page',
		)
	);

	if ( $home_id && ! is_wp_error( $home_id ) && $blog_id && ! is_wp_error( $blog_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'page_for_posts', $blog_id );
	}

	gourav_seed_home();
}
add_action( 'after_switch_theme', 'gourav_setup_pages' );
