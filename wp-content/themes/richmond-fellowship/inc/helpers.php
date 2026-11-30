<?php
/**
 * Template helpers.
 *
 * @package richmond-fellowship
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Material Symbols icon.
 *
 * @param string $name  Icon name, e.g. "arrow_forward".
 * @param string $class Extra classes (size, colour).
 */
function rf_icon( $name, $class = '' ) {
	return '<span class="material-symbols-outlined ' . esc_attr( $class ) . '" aria-hidden="true">' . esc_html( $name ) . '</span>';
}

/**
 * The template rotates three accent colours across cards. Full class names are
 * written out so Tailwind keeps them in the compiled stylesheet.
 *
 * @param int $index Position of the card in its list.
 */
function rf_accent( $index ) {
	$accents = array(
		array(
			'text' => 'text-primary',
			'chip' => 'bg-primary-fixed/70 text-on-primary-fixed-variant',
		),
		array(
			'text' => 'text-secondary',
			'chip' => 'bg-secondary-fixed/70 text-on-secondary-fixed-variant',
		),
		array(
			'text' => 'text-tertiary',
			'chip' => 'bg-tertiary-fixed/70 text-on-tertiary-fixed-variant',
		),
	);
	return $accents[ absint( $index ) % 3 ];
}

/**
 * Story details entered in the "故事資料" box of a post.
 *
 * @param int|null $post_id Post ID, defaults to the current post.
 */
function rf_story( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return array(
		'person' => (string) get_post_meta( $post_id, 'rf_person', true ),
		'role'   => (string) get_post_meta( $post_id, 'rf_role', true ),
		'label'  => (string) get_post_meta( $post_id, 'rf_label', true ),
		'icon'   => (string) get_post_meta( $post_id, 'rf_icon', true ),
		'audio'  => (string) get_post_meta( $post_id, 'rf_audio', true ),
	);
}

/**
 * Main category of a post: the first one that is not the default "未分類".
 *
 * @param int|null $post_id Post ID, defaults to the current post.
 * @return WP_Term|null
 */
function rf_primary_category( $post_id = null ) {
	$terms = get_the_category( $post_id ? $post_id : get_the_ID() );
	if ( ! $terms ) {
		return null;
	}
	$default = (int) get_option( 'default_category' );
	foreach ( $terms as $term ) {
		if ( (int) $term->term_id !== $default ) {
			return $term;
		}
	}
	return $terms[0];
}

/**
 * Items of a menu location as a flat list, or an empty array when no menu is assigned.
 *
 * @param string $location Menu location.
 * @return array<int, array{title:string,url:string,current:bool,term_id:int}>
 */
function rf_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}

	$current_term = 0;
	if ( is_category() ) {
		$current_term = (int) get_queried_object_id();
	} elseif ( is_singular( 'post' ) ) {
		$term         = rf_primary_category( get_queried_object_id() );
		$current_term = $term ? (int) $term->term_id : 0;
	}

	$out = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue; // The design has a single level.
		}
		$is_category = 'taxonomy' === $item->type && 'category' === $item->object;
		$current     = $is_category
			? ( $current_term && (int) $item->object_id === $current_term )
			: ( is_page() && 'page' === $item->object && (int) $item->object_id === (int) get_queried_object_id() );

		$out[] = array(
			'title'   => $item->title,
			'url'     => $item->url,
			'current' => (bool) $current,
			'term_id' => $is_category ? (int) $item->object_id : 0,
		);
	}
	return $out;
}

/**
 * Story categories, in the order of the header menu. Without a menu: every
 * top-level category that has stories.
 *
 * @return WP_Term[]
 */
function rf_story_categories() {
	$terms = array();
	foreach ( rf_menu_items( 'primary' ) as $item ) {
		if ( $item['term_id'] ) {
			$term = get_term( $item['term_id'], 'category' );
			if ( $term && ! is_wp_error( $term ) ) {
				$terms[] = $term;
			}
		}
	}
	if ( $terms ) {
		return $terms;
	}

	$terms = get_categories(
		array(
			'parent'     => 0,
			'hide_empty' => true,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	return is_array( $terms ) ? $terms : array();
}

/**
 * Header menu: the assigned menu, or the story categories plus the wishes wall.
 */
function rf_primary_nav() {
	$items = rf_menu_items( 'primary' );
	if ( $items ) {
		return $items;
	}

	$current_term = 0;
	if ( is_category() ) {
		$current_term = (int) get_queried_object_id();
	} elseif ( is_singular( 'post' ) ) {
		$term         = rf_primary_category( get_queried_object_id() );
		$current_term = $term ? (int) $term->term_id : 0;
	}

	foreach ( rf_story_categories() as $term ) {
		$items[] = array(
			'title'   => $term->name,
			'url'     => get_category_link( $term ),
			'current' => (int) $term->term_id === $current_term,
			'term_id' => (int) $term->term_id,
		);
	}
	$items[] = array(
		'title'   => '同路人寄語牆',
		'url'     => home_url( '/#wishes' ),
		'current' => false,
		'term_id' => 0,
	);
	return $items;
}

/**
 * Short line under a category title on the homepage. Falls back to the category description.
 *
 * @param WP_Term $term Category.
 */
function rf_category_tagline( $term ) {
	$tagline = (string) get_term_meta( $term->term_id, 'rf_tagline', true );
	return '' !== $tagline ? $tagline : wp_strip_all_tags( $term->description );
}

/**
 * Link set in Appearance → Customize → 利民會設定, "#" until one is entered.
 *
 * @param string $key donate | help | learn | share.
 */
function rf_link( $key ) {
	$url = (string) get_theme_mod( 'rf_' . $key . '_url', '' );
	return '' !== $url ? $url : '#';
}

/**
 * Numbered pagination styled like the template.
 *
 * @param WP_Query|null $query Query to paginate, defaults to the main query.
 */
function rf_pagination( $query = null ) {
	global $wp_query;
	$query = $query ? $query : $wp_query;
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return;
	}
	$current = max( 1, (int) get_query_var( 'paged' ) );
	$base    = 'w-9 h-9 inline-flex items-center justify-center rounded-full';

	echo '<nav class="flex items-center justify-center gap-2 mt-space-xl font-label-lg text-label-lg" aria-label="分頁">';

	if ( $current > 1 ) {
		printf(
			'<a href="%s" aria-label="上一頁" class="%s text-on-surface-variant hover:bg-surface-container">%s</a>',
			esc_url( get_pagenum_link( $current - 1 ) ),
			esc_attr( $base ),
			rf_icon( 'chevron_left', 'text-[18px]' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	} else {
		printf( '<span class="%s text-on-surface-variant/40">%s</span>', esc_attr( $base ), rf_icon( 'chevron_left', 'text-[18px]' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	$gap = false;
	for ( $page = 1; $page <= $total; $page++ ) {
		// Always show the first, last and the pages around the current one.
		if ( 1 !== $page && $total !== $page && abs( $page - $current ) > 1 ) {
			if ( ! $gap ) {
				echo '<span class="w-6 text-center text-on-surface-variant/60">…</span>';
				$gap = true;
			}
			continue;
		}
		$gap = false;
		if ( $page === $current ) {
			printf(
				'<a href="%s" aria-current="page" class="%s bg-primary-fixed text-on-primary-fixed-variant font-semibold">%d</a>',
				esc_url( get_pagenum_link( $page ) ),
				esc_attr( $base ),
				(int) $page
			);
		} else {
			printf(
				'<a href="%s" class="%s text-on-surface-variant hover:bg-surface-container">%d</a>',
				esc_url( get_pagenum_link( $page ) ),
				esc_attr( $base ),
				(int) $page
			);
		}
	}

	if ( $current < $total ) {
		printf(
			'<a href="%s" aria-label="下一頁" class="%s text-on-surface-variant hover:bg-surface-container">%s</a>',
			esc_url( get_pagenum_link( $current + 1 ) ),
			esc_attr( $base ),
			rf_icon( 'chevron_right', 'text-[18px]' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	} else {
		printf( '<span class="%s text-on-surface-variant/40">%s</span>', esc_attr( $base ), rf_icon( 'chevron_right', 'text-[18px]' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '</nav>';
}

/**
 * The site logo (Appearance → Customize → Site Identity) as an <img>, with the site name as alt text.
 *
 * @param string $class Classes for the image (size).
 */
function rf_logo_image( $class ) {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		return '';
	}
	return wp_get_attachment_image(
		$logo_id,
		'full',
		false,
		array(
			'class'   => $class,
			'alt'     => get_bloginfo( 'name' ) . ' ' . get_bloginfo( 'description' ),
			'loading' => 'eager',
		)
	);
}

/**
 * Whether a story contains a video (shows a play badge on its card).
 *
 * @param int|null $post_id Post ID, defaults to the current post.
 */
function rf_has_video( $post_id = null ) {
	$post = get_post( $post_id );
	return $post && ( has_block( 'core/video', $post ) || has_block( 'core/embed', $post ) );
}

/**
 * Round play badge laid over a card image.
 */
function rf_play_badge() {
	return '<span class="absolute inset-0 flex items-center justify-center pointer-events-none" aria-hidden="true"><span class="w-14 h-14 rounded-full bg-surface-container-lowest/90 backdrop-blur-md shadow-md flex items-center justify-center text-primary"><span class="material-symbols-outlined text-[32px]" style="font-variation-settings: \'FILL\' 1;">play_arrow</span></span></span>';
}

/**
 * target/rel attributes that open a link to another website in a new tab.
 * Links within this site get nothing (they open in the same tab).
 *
 * @param string $url Link address.
 */
function rf_new_tab( $url ) {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! $host || wp_parse_url( home_url(), PHP_URL_HOST ) === $host ) {
		return '';
	}
	return ' target="_blank" rel="noopener"';
}
