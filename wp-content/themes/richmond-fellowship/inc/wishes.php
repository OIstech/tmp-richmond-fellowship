<?php
/**
 * 同路人寄語牆: the notes on the homepage wall and the "分享故事" form.
 *
 * A note is a "寄語" post: the content is the message, the title is the name.
 * Notes sent by visitors are saved as "待審" and appear only after an editor publishes them.
 *
 * @package richmond-fellowship
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const RF_WISH_NAME_MAX    = 30;
const RF_WISH_MESSAGE_MAX = 50;

add_action(
	'init',
	function () {
		register_post_type(
			'rf_wish',
			array(
				'labels'              => array(
					'name'          => '同路人寄語',
					'singular_name' => '寄語',
					'add_new_item'  => '新增寄語',
					'edit_item'     => '編輯寄語',
					'all_items'     => '全部寄語',
					'menu_name'     => '同路人寄語',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'exclude_from_search' => true,
				'menu_icon'           => 'dashicons-heart',
				'menu_position'       => 21,
				'supports'            => array( 'title', 'editor' ),
			)
		);
	}
);

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		return 'rf_wish' === $post->post_type ? '署名，例如：沙田 小鳥' : $text;
	},
	10,
	2
);

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'rf/v1',
			'/wishes',
			array(
				'methods'             => 'POST',
				'callback'            => 'rf_submit_wish',
				'permission_callback' => '__return_true', // Public form; protected by the honeypot and rate limit below.
			)
		);
	}
);

/**
 * Save a note sent from the "分享故事" form as pending.
 *
 * @param WP_REST_Request $request Request.
 */
function rf_submit_wish( WP_REST_Request $request ) {
	// Honeypot: real visitors never see or fill this field.
	if ( '' !== (string) $request->get_param( 'website' ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	$name    = trim( sanitize_text_field( (string) $request->get_param( 'name' ) ) );
	$message = trim( sanitize_textarea_field( (string) $request->get_param( 'message' ) ) );

	if ( '' === $name || '' === $message ) {
		return new WP_Error( 'rf_wish_empty', '請填寫名字和說話。', array( 'status' => 400 ) );
	}
	if ( mb_strlen( $name ) > RF_WISH_NAME_MAX || mb_strlen( $message ) > RF_WISH_MESSAGE_MAX ) {
		return new WP_Error( 'rf_wish_too_long', '內容太長了。', array( 'status' => 400 ) );
	}

	// One note per visitor every 30 seconds.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'rf_wish_' . md5( $ip );
	if ( get_transient( $key ) ) {
		return new WP_Error( 'rf_wish_rate', '請稍後再試。', array( 'status' => 429 ) );
	}
	set_transient( $key, 1, 30 );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'rf_wish',
			'post_status'  => 'pending',
			'post_title'   => $name,
			'post_content' => $message,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'rf_wish_failed', '暫時未能送出，請稍後再試。', array( 'status' => 500 ) );
	}

	return new WP_REST_Response( array( 'ok' => true ), 201 );
}
