<?php
/**
 * Story row used in category lists (one story per row).
 *
 * Expects $args['index'] (position in the list) for the accent colour.
 *
 * @package richmond-fellowship
 */

$rf_story  = rf_story();
$rf_accent = rf_accent( isset( $args['index'] ) ? $args['index'] : 0 );
$rf_icon   = $rf_story['icon'] ? $rf_story['icon'] : ( $rf_story['audio'] ? 'headphones' : 'auto_stories' );
?>
<article class="group py-space-lg first:pt-0 border-b border-outline-variant/60 last:border-b-0">
	<a href="<?php the_permalink(); ?>" class="flex flex-col sm:flex-row gap-space-md sm:gap-space-lg">
		<div class="relative shrink-0 w-full sm:w-[260px] aspect-[4/3] overflow-hidden rounded-lg <?php echo has_post_thumbnail() ? 'bg-surface-container' : 'bg-tertiary-container/10 flex items-center justify-center'; ?>">
			<?php echo rf_has_video() ? rf_play_badge() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'rf-card',
					array(
						'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500',
						'alt'   => '',
					)
				);
				?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/placeholder', null, array( 'size' => 'sm' ) ); ?>
			<?php endif; ?>
		</div>
		<div class="flex-1 min-w-0 flex flex-col justify-center">
			<div class="flex flex-wrap items-center gap-2 mb-2">
				<?php if ( $rf_story['label'] ) : ?>
					<span class="inline-flex items-center gap-1 rounded-full <?php echo esc_attr( $rf_accent['chip'] ); ?> px-3 py-0.5 font-label-sm text-label-sm"><?php echo rf_icon( $rf_icon, 'text-[14px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $rf_story['label'] ); ?></span>
				<?php endif; ?>
				<time class="font-label-sm text-label-sm text-on-surface-variant" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</div>
			<h2 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors mb-1"><?php the_title(); ?></h2>
			<?php if ( $rf_story['person'] || $rf_story['role'] ) : ?>
				<div class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant mb-2">
					<?php if ( $rf_story['person'] ) : ?>
						<span class="font-medium <?php echo esc_attr( $rf_accent['text'] ); ?>"><?php echo esc_html( $rf_story['person'] ); ?></span>
					<?php endif; ?>
					<?php if ( $rf_story['person'] && $rf_story['role'] ) : ?>
						<span>•</span>
					<?php endif; ?>
					<?php if ( $rf_story['role'] ) : ?>
						<span><?php echo esc_html( $rf_story['role'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<p class="font-body-md text-body-md text-on-surface-variant line-clamp-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<span class="mt-space-sm inline-flex items-center gap-1 font-label-md text-label-md text-primary font-medium group-hover:translate-x-1 transition-transform">
				閱讀全文 <?php echo rf_icon( 'arrow_forward', 'text-[16px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
		</div>
	</a>
</article>
