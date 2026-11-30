<?php
/**
 * Story lists: category pages, other archives and search results (one story per row).
 *
 * @package richmond-fellowship
 */

get_header();
get_template_part( 'template-parts/background', 'simple' );

if ( is_search() ) {
	global $wp_query;
	$rf_title = '搜尋：' . get_search_query();
	$rf_intro = $wp_query->found_posts ? sprintf( '找到 %d 個故事', (int) $wp_query->found_posts ) : '';
} elseif ( is_archive() ) {
	$rf_title = single_term_title( '', false );
	$rf_title = $rf_title ? $rf_title : wp_strip_all_tags( get_the_archive_title() );
	$rf_intro = wp_strip_all_tags( get_the_archive_description() );
} else {
	$rf_title = get_the_title( (int) get_option( 'page_for_posts' ) );
	$rf_title = $rf_title ? $rf_title : '所有故事';
	$rf_intro = '';
}
?>
		<div class="relative z-10 w-full">
			<!-- List header -->
			<section class="max-w-[880px] mx-auto px-gutter pt-space-2xl pb-space-xl text-center">
				<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-on-surface"><?php echo esc_html( $rf_title ); ?></h1>
				<?php if ( $rf_intro ) : ?>
					<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-sm max-w-[640px] mx-auto"><?php echo esc_html( $rf_intro ); ?></p>
				<?php endif; ?>
			</section>
			<!-- Story list: one story per row -->
			<section class="max-w-[960px] mx-auto px-gutter pb-space-2xl">
				<div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/50 p-space-lg md:p-space-xl">
					<?php if ( have_posts() ) : ?>
						<?php
						$rf_index = 0;
						while ( have_posts() ) {
							the_post();
							get_template_part( 'template-parts/list-item', null, array( 'index' => $rf_index++ ) );
						}
						?>
					<?php else : ?>
						<p class="font-body-md text-body-md text-on-surface-variant text-center py-space-lg"><?php echo is_search() ? '找不到相關的故事，請試試其他字詞。' : '這裡暫時未有故事，請稍後再來看看。'; ?></p>
					<?php endif; ?>
				</div>
				<?php rf_pagination(); ?>
			</section>
		</div>
<?php
get_footer();
