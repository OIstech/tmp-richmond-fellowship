<?php
/**
 * Story card used in the homepage grids.
 *
 * Expects $args['index'] (position in the row) for the accent colour.
 *
 * @package richmond-fellowship
 */

$rf_story  = rf_story();
$rf_accent = rf_accent( isset( $args['index'] ) ? $args['index'] : 0 );
$rf_icon   = $rf_story['icon'] ? $rf_story['icon'] : ( $rf_story['audio'] ? 'headphones' : 'auto_stories' );

// The label chip that sits on top of the card visual.
$rf_chip = '';
if ( $rf_story['label'] ) {
	$rf_chip = sprintf(
		'<span class="inline-flex items-center gap-1 bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1 rounded-full %s font-label-sm text-label-sm shadow-sm">%s%s</span>',
		esc_attr( $rf_accent['text'] ),
		rf_icon( $rf_icon, 'text-[14px]' ),
		esc_html( $rf_story['label'] )
	);
}
?>
<article class="group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0_4px_24px_rgba(36,33,31,0.06)] hover:shadow-[0_12px_32px_rgba(36,33,31,0.12)] transition-all duration-300 flex flex-col">
	<?php if ( $rf_story['audio'] ) : ?>
		<!-- Audio story: wave visual and a small player -->
		<div class="relative aspect-[4/3] w-full overflow-hidden bg-tertiary-container/10 p-space-md flex flex-col justify-between" data-rf-audio>
			<div class="flex items-center justify-between z-10"><?php echo $rf_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="flex items-end justify-center gap-1.5 h-20 my-auto py-2" aria-hidden="true">
				<div class="w-1.5 bg-tertiary/40 rounded-full h-8 animate-pulse"></div>
				<div class="w-1.5 bg-tertiary/70 rounded-full h-14 animate-pulse" style="animation-delay: 150ms;"></div>
				<div class="w-1.5 bg-tertiary rounded-full h-16 animate-pulse" style="animation-delay: 300ms;"></div>
				<div class="w-1.5 bg-tertiary/90 rounded-full h-12 animate-pulse" style="animation-delay: 200ms;"></div>
				<div class="w-1.5 bg-tertiary/60 rounded-full h-6 animate-pulse" style="animation-delay: 450ms;"></div>
				<div class="w-1.5 bg-tertiary/80 rounded-full h-10 animate-pulse" style="animation-delay: 100ms;"></div>
				<div class="w-1.5 bg-tertiary rounded-full h-14 animate-pulse" style="animation-delay: 350ms;"></div>
				<div class="w-1.5 bg-tertiary/50 rounded-full h-7 animate-pulse" style="animation-delay: 250ms;"></div>
			</div>
			<div class="bg-surface-container-lowest/95 backdrop-blur-md rounded-xl p-2.5 flex items-center justify-between gap-2 shadow-sm z-10">
				<button type="button" class="w-9 h-9 rounded-full bg-tertiary text-on-tertiary flex items-center justify-center hover:bg-tertiary-container transition-colors" data-rf-audio-toggle aria-label="播放語音：<?php echo esc_attr( get_the_title() ); ?>">
					<?php echo rf_icon( 'play_arrow', 'text-[20px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<div class="flex-1 min-w-0">
					<div class="h-1.5 bg-surface-container-high rounded-full overflow-hidden">
						<div class="h-full bg-tertiary rounded-full w-0 transition-all duration-300" data-rf-audio-progress></div>
					</div>
					<div class="flex justify-between text-[10px] text-on-surface-variant mt-1 font-label-sm">
						<span data-rf-audio-time>00:00</span>
						<span data-rf-audio-duration>--:--</span>
					</div>
				</div>
				<audio preload="none" src="<?php echo esc_url( $rf_story['audio'] ); ?>"></audio>
			</div>
		</div>
	<?php elseif ( has_post_thumbnail() ) : ?>
		<a class="block relative aspect-[4/3] w-full overflow-hidden bg-surface-container" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'rf-card', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500' ) ); ?>
			<div class="absolute top-3 left-3"><?php echo $rf_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php echo rf_has_video() ? rf_play_badge() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	<?php else : ?>
		<!-- No picture: soft illustration built from icons -->
		<a class="relative aspect-[4/3] w-full overflow-hidden bg-tertiary-container/10 flex items-center justify-center" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<div class="absolute top-3 left-3 z-10"><?php echo $rf_chip; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="flex items-center -space-x-4 group-hover:-space-x-2 transition-all duration-500">
				<div class="w-16 h-16 rounded-full bg-primary-fixed/70 flex items-center justify-center text-primary ring-4 ring-surface-container-lowest">
					<?php echo rf_icon( 'person', 'text-[28px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<div class="w-20 h-20 rounded-full bg-secondary-fixed/70 flex items-center justify-center text-secondary ring-4 ring-surface-container-lowest z-10">
					<span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">favorite</span>
				</div>
				<div class="w-16 h-16 rounded-full bg-tertiary-fixed/70 flex items-center justify-center text-tertiary ring-4 ring-surface-container-lowest">
					<?php echo rf_icon( 'person', 'text-[28px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</a>
	<?php endif; ?>
	<div class="p-space-lg flex-1 flex flex-col justify-between">
		<div>
			<?php if ( $rf_story['person'] || $rf_story['role'] ) : ?>
				<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-2">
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
			<h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors mb-2">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h3>
			<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
		<div class="pt-space-md mt-space-md flex items-center justify-between">
			<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-medium group-hover:translate-x-1 transition-transform" href="<?php the_permalink(); ?>">
				閱讀全文<span class="sr-only">：<?php the_title(); ?></span> <?php echo rf_icon( 'arrow_forward', 'text-[16px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</article>
