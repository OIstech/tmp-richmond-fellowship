<?php
/**
 * Imports real stories from a folder prepared by build-stories.mjs:
 *   <dir>/stories.json  posts (category, title, date, story fields, featured image, block content)
 *   <dir>/media/        images, videos and logo.png
 *
 * Safe to run again: posts are matched by title, media by file name. Removes the demo stories
 * from tools/seed.php, renames categories to the names used in stories.json and sets the site logo.
 *
 * Usage inside WordPress: rf_import_stories( '/path/to/dir' );
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/post.php';

/**
 * Attachment for a media file, uploading it the first time.
 *
 * @param string $dir  Media folder.
 * @param string $file File name.
 * @param array  $log  Log lines.
 * @return int Attachment ID, 0 on failure.
 */
function rf_import_media( $dir, $file, &$log ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => 'rf_import_file',
			'meta_value'  => $file,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}

	$src = $dir . '/' . $file;
	if ( ! file_exists( $src ) ) {
		$log[] = "missing media: $file";
		return 0;
	}
	$uploads = wp_upload_dir();
	$target  = trailingslashit( $uploads['path'] ) . wp_unique_filename( $uploads['path'], $file );
	if ( ! copy( $src, $target ) ) {
		$log[] = "copy failed: $file";
		return 0;
	}
	$type = wp_check_filetype( $target );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => pathinfo( $file, PATHINFO_FILENAME ),
			'post_status'    => 'inherit',
		),
		$target
	);
	if ( ! $id || is_wp_error( $id ) ) {
		$log[] = "attachment failed: $file";
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $target ) );
	update_post_meta( $id, 'rf_import_file', $file );
	$log[] = "uploaded $file";
	return (int) $id;
}

/**
 * Category by name. "義工故事" also takes over the demo category with slug "volunteers".
 *
 * @param string $name Category name.
 * @return int Term ID.
 */
function rf_import_category( $name ) {
	$term = get_term_by( 'name', $name, 'category' );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$renames = array( '義工故事' => 'volunteers' );
	if ( isset( $renames[ $name ] ) ) {
		$term = get_term_by( 'slug', $renames[ $name ], 'category' );
		if ( $term ) {
			wp_update_term( $term->term_id, 'category', array( 'name' => $name ) );
			return (int) $term->term_id;
		}
	}
	$new = wp_insert_term( $name, 'category' );
	return is_wp_error( $new ) ? 0 : (int) $new['term_id'];
}

/**
 * Run the import.
 *
 * @param string $dir Folder with stories.json and media/.
 * @return string[] Log lines.
 */
function rf_import_stories( $dir ) {
	$log     = array();
	$stories = json_decode( (string) file_get_contents( $dir . '/stories.json' ), true );
	if ( ! is_array( $stories ) ) {
		return array( 'stories.json not found or invalid' );
	}
	$media = $dir . '/media';

	// Demo stories from tools/seed.php.
	$demo_titles = array(
		'用鏡頭記錄日常的轉變：在微風與落葉裡找回自己', '一點點光，照亮回家的路：在互助小組中卸下防備', '同行的聲音：從求助者轉化為傾聽者的心路歷程',
		'每天早上的十分鐘散步', '把情緒畫出來：一本顏色日記', '重新上班的第一個星期', '美玲：陪伴者的日常', '家明：按下快門的勇氣',
		'同行小組：我們並不孤單', '學會說「我也累了」', '廚房裡的兩個人', '星期三下午的茶聚', '一起種一個小花園',
		'退休後，我多了一班朋友', '走過同一條路，所以更明白', '一針一線的陪伴',
	);
	foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1 ) ) as $post ) {
		if ( in_array( $post->post_title, $demo_titles, true ) && ! get_post_meta( $post->ID, 'rf_import_key', true ) ) {
			wp_delete_post( $post->ID, true );
			$log[] = "deleted demo story: {$post->post_title}";
		}
	}

	foreach ( $stories as $story ) {
		$term_id = rf_import_category( $story['category'] );
		$content = implode( "\n\n", $story['blocks'] );

		// Upload every media file the content refers to and swap in its ID / URL.
		if ( preg_match_all( '/\{\{(?:ID|URL):([^}]+)\}\}/', $content, $m ) ) {
			foreach ( array_unique( $m[1] ) as $file ) {
				$id      = rf_import_media( $media, $file, $log );
				$content = str_replace(
					array( '{{ID:' . $file . '}}', '{{URL:' . $file . '}}' ),
					array( (string) $id, (string) wp_get_attachment_url( $id ) ),
					$content
				);
			}
		}

		$key      = md5( $story['title'] );
		$existing = get_posts(
			array(
				'post_type'   => 'post',
				'post_status' => 'any',
				'meta_key'    => 'rf_import_key',
				'meta_value'  => $key,
				'fields'      => 'ids',
				'numberposts' => 1,
			)
		);
		$postarr  = array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $story['title'],
			'post_content'  => $content,
			'post_excerpt'  => isset( $story['excerpt'] ) ? $story['excerpt'] : '',
			'post_date'     => $story['date'],
			'post_category' => array( $term_id ),
			'meta_input'    => array(
				'rf_import_key' => $key,
				'rf_person'     => $story['person'],
				'rf_role'       => $story['role'],
				'rf_label'      => $story['label'],
				'rf_icon'       => $story['icon'],
			),
		);
		if ( $existing ) {
			$postarr['ID'] = (int) $existing[0];
		}
		$post_id = wp_insert_post( wp_slash( $postarr ), true );
		if ( is_wp_error( $post_id ) ) {
			$log[] = "failed: {$story['title']}: " . $post_id->get_error_message();
			continue;
		}

		if ( ! empty( $story['featured'] ) ) {
			$thumb = rf_import_media( $media, $story['featured'], $log );
			if ( $thumb ) {
				set_post_thumbnail( $post_id, $thumb );
			}
		} else {
			delete_post_thumbnail( $post_id );
		}
		$log[] = ( $existing ? 'updated' : 'created' ) . " [{$story['category']}] {$story['title']}";
	}

	// Site logo.
	if ( file_exists( $media . '/logo.png' ) ) {
		$logo = rf_import_media( $media, 'logo.png', $log );
		if ( $logo ) {
			set_theme_mod( 'custom_logo', $logo );
			update_post_meta( $logo, '_wp_attachment_image_alt', '利民會 Richmond Fellowship of Hong Kong' );
			$log[] = 'logo set';
		}
	}

	return $log;
}
