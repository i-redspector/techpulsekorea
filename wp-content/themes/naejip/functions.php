<?php
/**
 * Naejip theme — The Schneider Team (내집장만).
 *
 * @package naejip
 */

defined( 'ABSPATH' ) || exit;

define( 'NJ_THEME_VERSION', '1.0.0' );
define( 'NJ_THEME_DIR', get_template_directory() );
define( 'NJ_THEME_URI', get_template_directory_uri() );

require NJ_THEME_DIR . '/inc/customizer.php';
require NJ_THEME_DIR . '/inc/template-tags.php';
require NJ_THEME_DIR . '/inc/seo.php';

/**
 * Theme setup.
 */
function nj_theme_setup() {
	load_theme_textdomain( 'naejip', NJ_THEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/editor.css' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => '메인 메뉴 (Header)',
			'footer'  => '푸터 메뉴 (Footer)',
		)
	);

	// Newspaper covers are ~ 700 × 760.
	add_image_size( 'nj-cover', 460, 500, false );
	add_image_size( 'nj-cover-sm', 180, 196, false );
	add_image_size( 'nj-card', 800, 520, true );
	add_image_size( 'nj-square', 480, 480, true );
}
add_action( 'after_setup_theme', 'nj_theme_setup' );

/**
 * Content width.
 */
function nj_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'nj_content_width', 0 );

/**
 * Should the slider assets load on this request?
 *
 * @return bool
 */
function nj_needs_slider() {
	return is_front_page() || is_page_template( 'page-templates/template-slideshow-samples.php' );
}

/**
 * Front-end assets.
 */
function nj_enqueue() {
	wp_enqueue_style( 'nj-fonts-pretendard', 'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'nj-fonts-serif', 'https://fonts.googleapis.com/css2?family=Noto+Serif+KR:wght@500;700;900&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'nj-main', NJ_THEME_URI . '/assets/css/main.css', array(), NJ_THEME_VERSION );
	wp_add_inline_style( 'nj-main', nj_brand_css() );

	wp_enqueue_script( 'nj-main', NJ_THEME_URI . '/assets/js/main.js', array(), NJ_THEME_VERSION, array( 'strategy' => 'defer' ) );

	if ( nj_needs_slider() ) {
		wp_enqueue_style( 'swiper', NJ_THEME_URI . '/assets/vendor/swiper/swiper-bundle.min.css', array(), '11.2.10' );
		wp_enqueue_script( 'swiper', NJ_THEME_URI . '/assets/vendor/swiper/swiper-bundle.min.js', array(), '11.2.10', array( 'strategy' => 'defer' ) );
		$deps = array( 'swiper' );
		if ( is_page_template( 'page-templates/template-slideshow-samples.php' ) || 'flipbook' === nj_slider_style() ) {
			wp_enqueue_script( 'page-flip', NJ_THEME_URI . '/assets/vendor/page-flip/page-flip.browser.js', array(), '2.0.7', array( 'strategy' => 'defer' ) );
			$deps[] = 'page-flip';
		}
		wp_enqueue_script( 'nj-slider', NJ_THEME_URI . '/assets/js/slider.js', $deps, NJ_THEME_VERSION, array( 'strategy' => 'defer' ) );
	}

	if ( is_page_template( 'page-templates/template-mortgage.php' ) ) {
		wp_enqueue_script( 'nj-mortgage', NJ_THEME_URI . '/assets/js/mortgage.js', array(), NJ_THEME_VERSION, array( 'strategy' => 'defer' ) );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nj_enqueue' );

/**
 * Preconnect to font hosts.
 *
 * @param array  $urls URLs.
 * @param string $relation Relation.
 * @return array
 */
function nj_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://cdn.jsdelivr.net';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'nj_resource_hints', 10, 2 );

/**
 * The single brand colour → CSS variables. Every accent on the site is derived from it.
 *
 * @return string
 */
function nj_brand_css() {
	$brand = sanitize_hex_color( get_theme_mod( 'nj_brand_color', '#1d6cc5' ) );
	$brand = $brand ? $brand : '#1d6cc5';
	return ':root{--brand:' . $brand . ';}';
}

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function nj_body_class( $classes ) {
	if ( ! function_exists( 'nj_get_issues' ) ) {
		$classes[] = 'nj-no-core';
	}
	return $classes;
}
add_filter( 'body_class', 'nj_body_class' );

/**
 * Warn the admin if the companion plugin is not active.
 */
function nj_require_core_notice() {
	if ( function_exists( 'nj_get_issues' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Naejip theme:</strong> please activate the <em>Naejip Core</em> plugin (Plugins → Installed Plugins). It powers the newspaper slideshow, agents and the contact form.</p></div>';
}
add_action( 'admin_notices', 'nj_require_core_notice' );

/**
 * Excerpt tweaks.
 */
add_filter(
	'excerpt_length',
	function () {
		return 48;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Archive titles without "Category:" prefix.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Show category tabs in a predictable order (seminar, info, home-care).
 *
 * @return WP_Term[]
 */
function nj_column_terms() {
	$out = array();
	foreach ( array( 'seminar', 'info', 'home-care' ) as $slug ) {
		$t = get_term_by( 'slug', $slug, 'category' );
		if ( $t ) {
			$out[] = $t;
		}
	}
	if ( ! $out ) {
		$out = get_categories(
			array(
				'hide_empty' => true,
				'number'     => 3,
				'exclude'    => array( (int) get_option( 'default_category' ) ),
			)
		);
	}
	return $out;
}

/**
 * Wrap tables/embeds in post content for responsive scrolling.
 *
 * @param string $content Content.
 * @return string
 */
function nj_content_filters( $content ) {
	if ( is_singular( 'post' ) ) {
		$content = preg_replace( '#<table(.*?)</table>#s', '<div class="table-scroll"><table$1</table></div>', $content );
	}
	return $content;
}
add_filter( 'the_content', 'nj_content_filters', 20 );

/* Tidy <head>: no shortlink / RSD / WLW / generator / emoji script. */
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
