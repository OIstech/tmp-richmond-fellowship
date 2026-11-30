<?php
/**
 * Richmond Fellowship theme.
 *
 * @package richmond-fellowship
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RF_VERSION', '0.1.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/story-fields.php';
require get_template_directory() . '/inc/wishes.php';
require get_template_directory() . '/inc/customizer.php';

/**
 * Theme supports, menus and image sizes.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 270,
				'width'       => 640,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		// 4:3 card image (home cards and category list) and the wide image on top of a story.
		add_image_size( 'rf-card', 800, 600, true );
		add_image_size( 'rf-hero', 2080, 1170, false );

		register_nav_menus(
			array(
				'primary'        => '頁首選單',
				'footer_explore' => '頁尾：探索與共鳴',
				'footer_about'   => '頁尾：關於與支持',
				'footer_legal'   => '頁尾：條款連結',
			)
		);
	}
);

/**
 * Fonts, compiled Tailwind stylesheet and the small front-end script.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'rf-fonts',
			'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+TC:wght@400;500;600;700&family=Noto+Sans+JP:wght@400;500;600;700&display=swap',
			array(),
			null
		);
		wp_enqueue_style(
			'rf-icons',
			'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
			array(),
			null
		);

		$css = get_template_directory() . '/assets/css/theme.css';
		wp_enqueue_style(
			'rf-theme',
			get_template_directory_uri() . '/assets/css/theme.css',
			array(),
			file_exists( $css ) ? (string) filemtime( $css ) : RF_VERSION
		);

		$js = get_template_directory() . '/assets/js/theme.js';
		wp_enqueue_script(
			'rf-theme',
			get_template_directory_uri() . '/assets/js/theme.js',
			array(),
			file_exists( $js ) ? (string) filemtime( $js ) : RF_VERSION,
			true
		);
		wp_localize_script(
			'rf-theme',
			'rfTheme',
			array( 'wishEndpoint' => esc_url_raw( rest_url( 'rf/v1/wishes' ) ) )
		);
	}
);

add_filter(
	'wp_resource_hints',
	function ( $urls, $relation_type ) {
		if ( 'preconnect' === $relation_type ) {
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

// "文章標題｜利民會", as in the template.
add_filter(
	'document_title_separator',
	function () {
		return '｜';
	}
);

// Category pages list five stories per page, like the template.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && ( $query->is_archive() || $query->is_search() ) ) {
			$query->set( 'posts_per_page', 5 );
		}
		// Search looks in stories only (not pages such as the privacy policy).
		if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
			$query->set( 'post_type', 'post' );
		}
	}
);

// Plain excerpts without the "[…]" tail; the cards clamp the text with CSS.
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Favicon (from the Drive: richmond/favicon_0.ico). A Site Icon chosen in
 * Appearance → Customize → Site Identity takes over when set.
 */
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		$img = get_template_directory_uri() . '/assets/img/';
		printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url( $img . 'favicon.ico' ) );
		printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( $img . 'icon-192.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
	},
	2
);

// Browsers also ask for /favicon.ico directly; WordPress would answer with its own "W" logo.
add_action(
	'do_faviconico',
	function () {
		if ( ! has_site_icon() ) {
			wp_safe_redirect( get_template_directory_uri() . '/assets/img/favicon.ico', 301 );
			exit;
		}
	}
);
