<?php
/**
 * A single story.
 *
 * @package richmond-fellowship
 */

get_header();
get_template_part( 'template-parts/background', 'simple' );

while ( have_posts() ) :
	the_post();
	$rf_story = rf_story();
	$rf_term  = rf_primary_category();
	// Meta line: 主角 • 身份 • 日期.
	$rf_meta = array();
	if ( $rf_story['person'] ) {
		$rf_meta[] = '<span class="font-medium text-primary">' . esc_html( $rf_story['person'] ) . '</span>';
	}
	if ( $rf_story['role'] ) {
		$rf_meta[] = '<span>' . esc_html( $rf_story['role'] ) . '</span>';
	}
	$rf_meta[] = '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';

	// Older story on the left, newer on the right, within the same category.
	$rf_prev = get_previous_post( true );
	$rf_next = get_next_post( true );
	?>
		<div class="relative z-10 w-full">
			<article>
				<!-- Story title -->
				<header class="max-w-[760px] mx-auto px-gutter pt-space-2xl pb-space-lg text-center">
					<?php if ( $rf_term ) : ?>
						<a href="<?php echo esc_url( get_category_link( $rf_term ) ); ?>" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-on-surface mb-space-sm">
							<?php echo rf_icon( 'arrow_back', 'text-[16px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $rf_term->name ); ?>
						</a>
					<?php endif; ?>
					<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-on-surface"><?php the_title(); ?></h1>
					<div class="flex flex-wrap items-center justify-center gap-2 mt-space-md font-label-md text-label-md text-on-surface-variant">
						<?php echo implode( '<span>•</span>', $rf_meta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</header>
				<?php if ( has_post_thumbnail() && ! rf_has_video() ) : // Video stories: the player shows the picture. ?>
					<!-- Featured image -->
					<div class="max-w-[1040px] mx-auto px-gutter">
						<div class="aspect-[16/9] md:aspect-[21/9] w-full overflow-hidden rounded-2xl bg-surface-container">
							<?php
							the_post_thumbnail(
								'rf-hero',
								array(
									'class'         => 'w-full h-full object-cover',
									'loading'       => 'eager',
									'fetchpriority' => 'high',
								)
							);
							?>
						</div>
					</div>
				<?php endif; ?>
				<!-- Story content -->
				<div class="rf-content max-w-[680px] mx-auto px-gutter py-space-2xl font-body-lg text-body-lg text-on-surface">
					<?php if ( $rf_story['audio'] ) : ?>
						<audio controls preload="metadata" src="<?php echo esc_url( $rf_story['audio'] ); ?>"></audio>
					<?php endif; ?>
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>
				<?php if ( $rf_prev || $rf_next ) : ?>
					<!-- Previous / next story -->
					<nav class="max-w-[1040px] mx-auto px-gutter pb-space-2xl" aria-label="上一篇及下一篇">
						<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md border-t border-outline-variant/60 pt-space-xl">
							<?php if ( $rf_prev ) : ?>
								<a href="<?php echo esc_url( get_permalink( $rf_prev ) ); ?>" class="group flex items-center gap-space-md rounded-2xl p-space-md hover:bg-surface-container-low transition-colors">
									<?php echo rf_icon( 'arrow_back', 'text-[22px] text-on-surface-variant group-hover:-translate-x-1 transition-transform' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div class="min-w-0">
										<div class="font-label-sm text-label-sm text-on-surface-variant mb-1">上一篇</div>
										<div class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2"><?php echo esc_html( get_the_title( $rf_prev ) ); ?></div>
									</div>
								</a>
							<?php else : ?>
								<span class="hidden md:block"></span>
							<?php endif; ?>
							<?php if ( $rf_next ) : ?>
								<a href="<?php echo esc_url( get_permalink( $rf_next ) ); ?>" class="group flex items-center justify-end gap-space-md rounded-2xl p-space-md text-right hover:bg-surface-container-low transition-colors">
									<div class="min-w-0">
										<div class="font-label-sm text-label-sm text-on-surface-variant mb-1">下一篇</div>
										<div class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2"><?php echo esc_html( get_the_title( $rf_next ) ); ?></div>
									</div>
									<?php echo rf_icon( 'arrow_forward', 'text-[22px] text-on-surface-variant group-hover:translate-x-1 transition-transform' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							<?php endif; ?>
						</div>
					</nav>
				<?php endif; ?>
			</article>
		</div>
	<?php
endwhile;

get_footer();
