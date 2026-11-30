<?php
/**
 * Picture placeholder for a story without a featured image: two people and a heart.
 *
 * Optional $args['size']: 'lg' (home cards, default) or 'sm' (category list).
 *
 * @package richmond-fellowship
 */

$rf_small = isset( $args['size'] ) && 'sm' === $args['size'];
$rf_side  = $rf_small ? 'w-12 h-12 ring-[3px]' : 'w-16 h-16 ring-4';
$rf_mid   = $rf_small ? 'w-16 h-16 ring-[3px]' : 'w-20 h-20 ring-4';
$rf_icon  = $rf_small ? 'text-[22px]' : 'text-[28px]';
$rf_heart = $rf_small ? 'text-[26px]' : 'text-[32px]';
?>
<div class="flex items-center <?php echo $rf_small ? '-space-x-3' : '-space-x-4'; ?> group-hover:-space-x-2 transition-all duration-500" aria-hidden="true">
	<div class="<?php echo esc_attr( $rf_side ); ?> rounded-full bg-primary-fixed/70 flex items-center justify-center text-primary ring-surface-container-lowest">
		<?php echo rf_icon( 'person', $rf_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="<?php echo esc_attr( $rf_mid ); ?> rounded-full bg-secondary-fixed/70 flex items-center justify-center text-secondary ring-surface-container-lowest z-10">
		<span class="material-symbols-outlined <?php echo esc_attr( $rf_heart ); ?>" style="font-variation-settings: 'FILL' 1;">favorite</span>
	</div>
	<div class="<?php echo esc_attr( $rf_side ); ?> rounded-full bg-tertiary-fixed/70 flex items-center justify-center text-tertiary ring-surface-container-lowest">
		<?php echo rf_icon( 'person', $rf_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
