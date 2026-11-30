<?php
/**
 * Appearance → Customize → 利民會設定: hero image and the action links.
 *
 * @package richmond-fellowship
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'rf_settings',
			array(
				'title'    => '利民會設定',
				'priority' => 30,
			)
		);

		$wp_customize->add_setting( 'rf_hero_image', array( 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'rf_hero_image',
				array(
					'label'       => '首頁主圖',
					'description' => '留空則使用主題內置的插畫。圖片的「替代文字」會用作圖片描述。',
					'section'     => 'rf_settings',
					'mime_type'   => 'image',
				)
			)
		);

		$links = array(
			'rf_donate_url' => '捐款連結（頁首「支持復元同行」及首頁「捐款」）',
			'rf_help_url'   => '求助連結',
			'rf_learn_url'  => '了解更多連結',
			'rf_share_url'  => '分享故事連結（例如網上表格）。留空則在網站內彈出表格，寄語會出現在「同路人寄語」待審。',
		);
		foreach ( $links as $id => $label ) {
			$wp_customize->add_setting( $id, array( 'sanitize_callback' => 'esc_url_raw' ) );
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $label,
					'section' => 'rf_settings',
					'type'    => 'url',
				)
			);
		}
	}
);
