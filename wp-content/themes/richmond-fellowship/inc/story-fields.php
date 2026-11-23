<?php
/**
 * Extra fields for stories (posts) and story categories.
 *
 * @package richmond-fellowship
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fields shown in the "故事資料" box: meta key => label, hint.
 */
function rf_story_fields() {
	return array(
		'rf_person' => array( '故事主角', '例如：思晴' ),
		'rf_role'   => array( '身份／簡介', '例如：走出抑鬱症第四年' ),
		'rf_label'  => array( '標籤', '例如：文字與攝影' ),
		'rf_icon'   => array( '標籤圖示', 'Material Symbols 圖示名稱，例如：photo_camera、headphones、groups' ),
		'rf_audio'  => array( '語音檔案網址', '選填。填寫後，首頁卡片會顯示語音播放器（mp3 網址）' ),
	);
}

add_action(
	'init',
	function () {
		foreach ( array_keys( rf_story_fields() ) as $key ) {
			register_post_meta(
				'post',
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => 'rf_audio' === $key ? 'esc_url_raw' : 'sanitize_text_field',
					'auth_callback'     => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
		register_term_meta(
			'category',
			'rf_tagline',
			array(
				'type'              => 'string',
				'single'            => true,
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	}
);

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'rf-story', '故事資料', 'rf_story_meta_box', 'post', 'normal', 'high' );
	}
);

/**
 * Render the story details box.
 *
 * @param WP_Post $post Post being edited.
 */
function rf_story_meta_box( $post ) {
	wp_nonce_field( 'rf_story_save', 'rf_story_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( rf_story_fields() as $key => $field ) {
		printf(
			'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%5$s" class="large-text" id="%1$s" name="%1$s" value="%3$s"><p class="description">%4$s</p></td></tr>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( get_post_meta( $post->ID, $key, true ) ),
			esc_html( $field[1] ),
			'rf_audio' === $key ? 'url' : 'text'
		);
	}
	echo '</tbody></table>';
}

add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['rf_story_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rf_story_nonce'] ), 'rf_story_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( array_keys( rf_story_fields() ) as $key ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$value = 'rf_audio' === $key ? esc_url_raw( $raw ) : sanitize_text_field( $raw );
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
);

/*
 * Category: short line shown under the category title on the homepage.
 */
add_action(
	'category_add_form_fields',
	function () {
		wp_nonce_field( 'rf_tagline_save', 'rf_tagline_nonce' );
		echo '<div class="form-field"><label for="rf_tagline">首頁標語</label><input type="text" name="rf_tagline" id="rf_tagline" value=""><p>首頁分類標題下方的一句說話。留空則使用「內容說明」。</p></div>';
	}
);

add_action(
	'category_edit_form_fields',
	function ( $term ) {
		wp_nonce_field( 'rf_tagline_save', 'rf_tagline_nonce' );
		printf(
			'<tr class="form-field"><th scope="row"><label for="rf_tagline">首頁標語</label></th><td><input type="text" name="rf_tagline" id="rf_tagline" value="%s"><p class="description">首頁分類標題下方的一句說話。留空則使用「內容說明」。</p></td></tr>',
			esc_attr( get_term_meta( $term->term_id, 'rf_tagline', true ) )
		);
	}
);

/**
 * Save the category tagline.
 *
 * @param int $term_id Category ID.
 */
function rf_save_tagline( $term_id ) {
	if ( ! isset( $_POST['rf_tagline'], $_POST['rf_tagline_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rf_tagline_nonce'] ), 'rf_tagline_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	update_term_meta( $term_id, 'rf_tagline', sanitize_text_field( wp_unslash( $_POST['rf_tagline'] ) ) );
}
add_action( 'created_category', 'rf_save_tagline' );
add_action( 'edited_category', 'rf_save_tagline' );
