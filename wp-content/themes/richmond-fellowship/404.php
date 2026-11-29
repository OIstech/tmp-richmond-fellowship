<?php
/**
 * Page not found.
 *
 * @package richmond-fellowship
 */

get_header();
get_template_part( 'template-parts/background', 'simple' );
?>
		<div class="relative z-10 w-full">
			<section class="max-w-[760px] mx-auto px-gutter py-space-2xl text-center">
				<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-on-surface">找不到這一頁</h1>
				<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-sm">這個頁面可能已經移走了。不如回到首頁，看看其他故事。</p>
				<a class="mt-space-lg inline-flex items-center gap-space-xs rounded-full bg-primary px-space-lg py-space-sm font-label-lg text-label-lg text-on-primary hover:bg-primary-container transition-all" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo rf_icon( 'arrow_back', 'text-[18px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>返回首頁
				</a>
			</section>
		</div>
<?php
get_footer();
