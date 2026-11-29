<?php
/**
 * Demo content for local development: the stories, categories and wall notes from the HTML template.
 *
 * Run inside WordPress (the Playground blueprint does this on `npm run dev`). Runs once per site;
 * delete the "rf_seeded" option to run it again. Not part of the theme and never needed on a live site.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( get_option( 'rf_seeded' ) ) {
	return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$rf_demo_dir = __DIR__ . '/demo';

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

/* ---- Media ---- */

/**
 * Copy a file into the media library and return the attachment ID (0 on failure).
 */
function rf_seed_attachment( $path, $title, $alt = '' ) {
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) ); // phpcs:ignore
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

$rf_images = array(
	'tea'      => rf_seed_attachment( $rf_demo_dir . '/story-2.jpg', '木桌上的花茶與相機', '陽光透過綠葉灑在木桌上，桌上有一杯花茶和一部舊相機。' ),
	'sunroom'  => rf_seed_attachment( $rf_demo_dir . '/story-1.jpg', '陽光房間與盆栽', '陽光灑進擺滿盆栽的房間，畫架上有一幅水彩畫。' ),
	'lakeside' => rf_seed_attachment( get_template_directory() . '/assets/img/hero.jpeg', '湖邊並肩而坐', '插畫：兩位朋友並肩坐在湖邊草坡，遠眺雪山與晨光。' ),
);

// A five-second soft tone, so the audio story card has something to play.
$rf_tone = '';
for ( $rf_i = 0; $rf_i < 40000; $rf_i++ ) {
	$rf_fade  = min( 1, $rf_i / 4000, ( 40000 - $rf_i ) / 4000 );
	$rf_tone .= chr( (int) round( 128 + 40 * $rf_fade * sin( 2 * M_PI * 330 * $rf_i / 8000 ) ) );
}
$rf_wav    = 'RIFF' . pack( 'V', 36 + strlen( $rf_tone ) ) . 'WAVEfmt ' . pack( 'VvvVVvv', 16, 1, 1, 8000, 8000, 1, 8 ) . 'data' . pack( 'V', strlen( $rf_tone ) ) . $rf_tone;
$rf_upload = wp_upload_bits( 'demo-audio.wav', null, $rf_wav );
$rf_audio  = '';
if ( empty( $rf_upload['error'] ) ) {
	$rf_audio_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'audio/wav',
			'post_title'     => '示範語音（五秒提示音）',
			'post_status'    => 'inherit',
		),
		$rf_upload['file']
	);
	$rf_audio    = $rf_audio_id ? wp_get_attachment_url( $rf_audio_id ) : '';
}

/* ---- Categories and stories ---- */

$rf_first_story_body = <<<'HTML'
<!-- wp:paragraph -->
<p>曾經好幾個月，我連拉開窗簾的力氣都沒有。每天醒來，房間是灰色的，時間好像停住了。家人問我想吃甚麼，我只會說「隨便」，因為連選擇也覺得很累。</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">一本空白的速寫本</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>第一次到中心，社工沒有問我很多問題。她只是送了我一本空白速寫本，說：「不用畫得好，畫甚麼都可以。」那天回家，我在第一頁畫了窗外的一棵樹。畫得歪歪的，但那是我很久以來第一次，認真看外面的世界。</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>後來，我把速寫本換成了一部舊相機。我開始走出門，拍下街角的野花、雨後的水窪、樓梯間的一束光。</p>
<!-- /wp:paragraph -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>相機不是為了拍得漂亮，而是提醒我：我還能看見美。</p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:heading -->
<h2 class="wp-block-heading">慢慢走，也是在往前</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>復元不是一條直線。有些星期我每天都出門拍照，有些星期我又回到床上。以前我會覺得自己失敗了，現在我會對自己說：今天休息，明天再看看。</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>四年過去了，我的相片已經存滿了好幾個硬碟。上個月，我第一次在中心的小型展覽中展出了十二張相片。站在相片前面，我看見的不只是風景，也是那個慢慢走回來的自己。</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">給正在路上的你</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>如果你現在也覺得很累，不用急著好起來。試試找一件很小的事情——看看窗外、喝一杯暖水、走到樓下。小小的一步，也是一步。</p>
<!-- /wp:paragraph -->
HTML;

// Story: title, date, 主角, 身份, 標籤, 圖示, image key ('' = none, 'audio' = audio story), excerpt.
$rf_categories = array(
	'recovery'   => array(
		'name'        => '復元故事',
		'tagline'     => '復元沒有一條指定的路，每個人都可以走出自己的步伐',
		'description' => '復元沒有一條指定的路，每個人都可以走出自己的步伐。這裡收集了不同人的復元經歷，用文字、相片和聲音記錄下來。',
		'stories'     => array(
			array( '用鏡頭記錄日常的轉變：在微風與落葉裡找回自己', '2026-10-28', '思晴', '走出抑鬱症第四年', '文字與攝影', 'photo_camera', 'tea', '曾經好幾個月連拉開窗簾的力氣都沒有。直到利民會社工送給我一本空白速寫本，我開始走出門拍下街角的野花。相機不是為了拍得漂亮，而是提醒我：我還能看見美。' ),
			array( '一點點光，照亮回家的路：在互助小組中卸下防備', '2026-10-15', '小柔', '精神分裂症復元歷程', '文字', 'psychology', 'sunroom', '幻聽最嚴重時，世界像一個充滿刺耳噪音的鐵盒。利民會的同路人支援小組沒有人質疑我的恐懼，大家只是安靜地泡好花茶遞給我。那是我五年來第一次感覺被完整理解。' ),
			array( '同行的聲音：從求助者轉化為傾聽者的心路歷程', '2026-10-02', '家明', '朋輩支援專員 (Peer Specialist)', '語音', 'headphones', 'audio', '用我經歷過的痛，去接住另一個正在下墜的人。復元不是沒有傷疤，而是能帶著傷疤，溫柔地對待世界。' ),
			array( '每天早上的十分鐘散步', '2026-09-20', '阿樂', '焦慮症復元第二年', '文字', 'directions_walk', 'lakeside', '以前一出門心就跳得很快。後來我給自己定了一個很小的目標：每天早上只走十分鐘。不用走得遠，只要走出去。' ),
			array( '把情緒畫出來：一本顏色日記', '2026-09-08', '慧儀', '躁鬱症復元歷程', '文字與繪畫', 'palette', 'sunroom', '高低起伏的日子裡，我開始用顏色記錄心情。藍色、橙色、灰色……慢慢地，我學會在顏色轉變之前，先照顧好自己。' ),
			array( '重新上班的第一個星期', '2026-08-25', '志文', '重返職場半年', '文字', 'work', 'tea', '離開職場三年後，第一天上班我提早了一小時出門。同事只是問了一句「食咗飯未」，我就知道，我可以慢慢來。' ),
		),
	),
	'carers'     => array(
		'name'        => '照顧者同行故事',
		'tagline'     => '陪伴不代表一個人承擔所有',
		'description' => '陪伴不代表一個人承擔所有。照顧者的心聲、疲累與小小的喜悅，都值得被聽見。',
		'stories'     => array(
			array( '美玲：陪伴者的日常', '2026-10-25', '美玲', '照顧者', '自我照顧', 'self_care', 'tea', '家人患病之後，我先學懂照顧一個人之前，也需要照顧自己。' ),
			array( '家明：按下快門的勇氣', '2026-10-11', '家明', '照顧者', '家庭與突破', 'photo_camera', 'sunroom', '相入面不只是病，還有笑容，也有一直被忽略的日常。' ),
			array( '同行小組：我們並不孤單', '2026-09-29', '同行小組', '三位照顧者', '社群與支援', 'groups', '', '三位照顧者分享如何在同行小組中找到資訊、空間與支持。' ),
			array( '學會說「我也累了」', '2026-09-14', '陳太', '照顧兒子七年', '自我照顧', 'self_care', 'tea', '以前我覺得，說累就是不夠愛他。後來社工告訴我：承認自己累，才可以走得更遠。' ),
			array( '廚房裡的兩個人', '2026-09-01', '志強', '照顧太太', '家庭', 'soup_kitchen', 'sunroom', '她狀態不好的時候，我們就一起煮一碗簡單的麵。不用說太多話，在同一個空間裡，已經是一種陪伴。' ),
		),
	),
	'volunteers' => array(
		'name'        => '義工同行故事',
		'tagline'     => '有些同行，不是走在前面，而是在旁邊一起走',
		'description' => '有些同行，不是走在前面，而是在旁邊一起走。',
		'stories'     => array(
			array( '星期三下午的茶聚', '2026-10-30', '阿雯', '葵芳 義工', '陪伴', 'local_cafe', 'tea', '每星期三，我都會到中心和會員一起泡茶、聊天。起初我以為義工要「幫」別人，後來才發現，很多時候只是坐在旁邊，就已經足夠。' ),
			array( '一起種一個小花園', '2026-10-18', '子軒', '大學生義工', '社區活動', 'potted_plant', 'sunroom', '我們在天台開了一個小小的花園。種子要等，花要等，人也要等。我在那裡學會了耐心，也交到了很好的朋友。' ),
			array( '退休後，我多了一班朋友', '2026-10-06', '黃先生', '退休義工', '探訪', 'diversity_3', 'lakeside', '退休後我以為日子會變得很空。現在每星期去探訪兩次，聽他們說以前的故事。原來被需要，也是一種很溫暖的感覺。' ),
			array( '走過同一條路，所以更明白', '2026-09-22', '曉晴', '朋輩義工', '朋輩同行', 'handshake', 'tea', '我也曾經是會員。現在以義工的身份回來，我知道那種說不出口的感受。我不用給答案，只要讓對方知道：你不是一個人。' ),
			array( '一針一線的陪伴', '2026-09-10', '美華', '手作班義工', '手作', 'content_cut', 'sunroom', '在手作班，大家一邊縫，一邊慢慢說起自己的事。做得快慢都不要緊，重要的是我們一起完成了一件作品。' ),
		),
	),
);

$rf_menu_terms = array();
$rf_is_first   = true;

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
	$rf_term_id = (int) $rf_term['term_id'];
	update_term_meta( $rf_term_id, 'rf_tagline', $rf_category['tagline'] );
	$rf_menu_terms[] = $rf_term_id;

	foreach ( $rf_category['stories'] as $rf_story ) {
		list( $rf_title, $rf_date, $rf_person, $rf_role, $rf_label, $rf_icon, $rf_image, $rf_excerpt ) = $rf_story;

		$rf_body = $rf_is_first
			? $rf_first_story_body
			: "<!-- wp:paragraph -->\n<p>" . esc_html( $rf_excerpt ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>（示範內容：請在後台編輯這篇故事，換上完整的文字。）</p>\n<!-- /wp:paragraph -->";

		$rf_post_id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $rf_title,
				'post_excerpt'  => $rf_excerpt,
				'post_content'  => $rf_body,
				'post_date'     => $rf_date . ' 10:00:00',
				'post_category' => array( $rf_term_id ),
				'meta_input'    => array(
					'rf_person' => $rf_person,
					'rf_role'   => $rf_role,
					'rf_label'  => $rf_label,
					'rf_icon'   => $rf_icon,
				),
			)
		);
		$rf_is_first = false;
		if ( ! $rf_post_id || is_wp_error( $rf_post_id ) ) {
			continue;
		}
		if ( 'audio' === $rf_image ) {
			if ( $rf_audio ) {
				update_post_meta( $rf_post_id, 'rf_audio', $rf_audio );
			}
		} elseif ( $rf_image && ! empty( $rf_images[ $rf_image ] ) ) {
			set_post_thumbnail( $rf_post_id, $rf_images[ $rf_image ] );
		}
	}
}

/* ---- Wall notes: name => message ---- */
$rf_wishes = array(
	'沙田 復元路上的小鳥' => '原來，一小步也是一步。感謝利民會的故事，讓我今天終於有勇氣打開大門散步。',
	'利民會臨床心理學家'  => '給正感到疲憊的朋友：允許自己今天只呼吸、只發呆，這本身就是很了不起的努力。',
	'東區同路人家屬'    => '致全天下的照顧者：你們已經做得非常棒了，今天請記得獎勵自己一個甜品！',
	'葵芳 義工 阿雯'   => '今天曬到了溫暖的太陽，心情也放晴了一點點。你也一樣，慢慢走，沒關係的。',
);
$rf_minute = 0;
foreach ( $rf_wishes as $rf_name => $rf_message ) {
	wp_insert_post(
		array(
			'post_type'    => 'rf_wish',
			'post_status'  => 'publish',
			'post_title'   => $rf_name,
			'post_content' => $rf_message,
			'post_date'    => '2026-11-01 10:0' . ( $rf_minute++ ) . ':00', // Keeps the template's order (newest first).
		)
	);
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
echo "Demo content created.\n";
