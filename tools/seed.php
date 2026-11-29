<?php
/**
 * First-run setup for a new site: settings, the three story categories and the header menu.
 * No stories or sample content: load the real stories with tools/import-stories.php.
 *
 * Run inside WordPress (the Playground blueprint does this on `npm run dev`). Runs once per site;
 * delete the "rf_seeded" option to run it again. Not part of the theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( get_option( 'rf_seeded' ) ) {
	return;
}

/* ---- Site settings ---- */
update_option( 'blogname', '利民會' );
update_option( 'blogdescription', 'Richmond Fellowship of Hong Kong' );
update_option( 'timezone_string', 'Asia/Hong_Kong' );
update_option( 'date_format', 'Y年n月j日' );
// Category + post ID: Chinese titles make %-encoded slugs, which Playground's server does not route.
global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%category%/%post_id%/' );
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );

// Remove the "Hello world!" post and "Sample Page" that come with a new site.
foreach ( array( 1, 2 ) as $rf_default_id ) {
	if ( get_post( $rf_default_id ) ) {
		wp_delete_post( $rf_default_id, true );
	}
}

/* ---- Categories (names match the folders on the shared Drive) ---- */
$rf_categories = array(
	'recovery'   => array(
		'name'        => '復元故事',
		'tagline'     => '復元沒有一條指定的路，每個人都可以走出自己的步伐',
		'description' => '復元沒有一條指定的路，每個人都可以走出自己的步伐。這裡收集了不同人的復元經歷，用文字、相片和聲音記錄下來。',
	),
	'carers'     => array(
		'name'        => '照顧者同行故事',
		'tagline'     => '陪伴不代表一個人承擔所有',
		'description' => '陪伴不代表一個人承擔所有。照顧者的心聲、疲累與小小的喜悅，都值得被聽見。',
	),
	'volunteers' => array(
		'name'        => '義工故事',
		'tagline'     => '有些同行，不是走在前面，而是在旁邊一起走',
		'description' => '有些同行，不是走在前面，而是在旁邊一起走。',
	),
);

$rf_menu_terms = array();
foreach ( $rf_categories as $rf_slug => $rf_category ) {
	$rf_term = wp_insert_term(
		$rf_category['name'],
		'category',
		array(
			'slug'        => $rf_slug,
			'description' => $rf_category['description'],
		)
	);
	if ( is_wp_error( $rf_term ) ) {
		continue;
	}
	update_term_meta( (int) $rf_term['term_id'], 'rf_tagline', $rf_category['tagline'] );
	$rf_menu_terms[] = (int) $rf_term['term_id'];
}

/* ---- Header menu ---- */
$rf_menu_id = wp_create_nav_menu( '頁首選單' );
if ( ! is_wp_error( $rf_menu_id ) ) {
	foreach ( $rf_menu_terms as $rf_term_id ) {
		wp_update_nav_menu_item(
			$rf_menu_id,
			0,
			array(
				'menu-item-type'      => 'taxonomy',
				'menu-item-object'    => 'category',
				'menu-item-object-id' => $rf_term_id,
				'menu-item-status'    => 'publish',
			)
		);
	}
	wp_update_nav_menu_item(
		$rf_menu_id,
		0,
		array(
			'menu-item-type'   => 'custom',
			'menu-item-title'  => '同路人寄語牆',
			'menu-item-url'    => home_url( '/#wishes' ),
			'menu-item-status' => 'publish',
		)
	);
	$rf_locations            = get_theme_mod( 'nav_menu_locations', array() );
	$rf_locations['primary'] = $rf_menu_id;
	set_theme_mod( 'nav_menu_locations', $rf_locations );
}

flush_rewrite_rules();
update_option( 'rf_seeded', gmdate( 'c' ) );
echo "Site set up.\n";
