<?php
/**
 * Site footer.
 *
 * @package richmond-fellowship
 */

$rf_link_class = 'font-body-md text-body-md text-on-surface-variant hover:text-on-surface transition-colors';

// 探索與共鳴: the assigned menu, or the story categories.
$rf_explore = rf_menu_items( 'footer_explore' );
if ( ! $rf_explore ) {
	foreach ( rf_story_categories() as $rf_term ) {
		$rf_explore[] = array(
			'title' => $rf_term->name,
			'url'   => get_category_link( $rf_term ),
		);
	}
	$rf_explore[] = array(
		'title' => '同路人寄語牆',
		'url'   => home_url( '/#wishes' ),
	);
}

// 關於與支持: the assigned menu, or the links from the Customizer.
$rf_about = rf_menu_items( 'footer_about' );
if ( ! $rf_about ) {
	$rf_about = array(
		array(
			'title' => '認識利民會',
			'url'   => rf_link( 'learn' ),
		),
		array(
			'title' => '立即支持捐款',
			'url'   => rf_link( 'donate' ),
		),
		array(
			'title' => '尋求支援',
			'url'   => rf_link( 'help' ),
		),
	);
}

$rf_legal = rf_menu_items( 'footer_legal' );
?>
	</main>
	<footer class="w-full bg-surface-container-low shadow-[0_-4px_24px_rgba(36,33,31,0.03)]">
		<div class="max-w-[1240px] mx-auto px-gutter pt-space-2xl pb-space-xl">
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-space-xl pb-space-2xl">
				<div class="lg:col-span-5 flex flex-col gap-space-md">
					<?php if ( has_custom_logo() ) : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="self-start"><?php echo rf_logo_image( 'h-20 w-auto' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php else : ?>
					<div class="flex items-center gap-space-sm">
						<div class="w-9 h-9 rounded-full bg-primary-container flex items-center justify-center text-on-primary">
							<?php echo rf_icon( 'spa', 'text-[20px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<div class="flex flex-col">
							<span class="font-headline-sm text-headline-sm text-primary font-semibold"><?php bloginfo( 'name' ); ?></span>
							<span class="font-label-sm text-label-sm text-on-surface-variant font-medium"><?php bloginfo( 'description' ); ?></span>
						</div>
					</div>
					<?php endif; ?>
					<p class="font-body-md text-body-md text-on-surface-variant max-w-md">自 1984 年起推動香港社區精神健康發展，相信每個人都擁有復元能力與尊嚴。以「同行、希望、接納」為本，傾聽每一位復元人士與照顧者的生命故事。</p>
					<div class="flex items-center gap-space-sm pt-space-xs text-on-surface-variant">
						<?php echo rf_icon( 'favorite', 'text-[20px] text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="font-body-sm text-body-sm">精神健康綜合社區服務 · 照顧者喘息平台</span>
					</div>
				</div>
				<div class="lg:col-span-3 flex flex-col gap-space-sm">
					<h3 class="font-headline-sm text-headline-sm text-primary font-medium mb-space-xs">探索與共鳴</h3>
					<nav class="flex flex-col gap-space-xs" aria-label="探索與共鳴">
						<?php foreach ( $rf_explore as $rf_item ) : ?>
							<a class="<?php echo esc_attr( $rf_link_class ); ?>" href="<?php echo esc_url( $rf_item['url'] ); ?>"<?php echo rf_new_tab( $rf_item['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $rf_item['title'] ); ?></a>
						<?php endforeach; ?>
					</nav>
				</div>
				<div class="lg:col-span-2 flex flex-col gap-space-sm">
					<h3 class="font-headline-sm text-headline-sm text-primary font-medium mb-space-xs">關於與支持</h3>
					<nav class="flex flex-col gap-space-xs" aria-label="關於與支持">
						<?php foreach ( $rf_about as $rf_item ) : ?>
							<a class="<?php echo esc_attr( $rf_link_class ); ?>" href="<?php echo esc_url( $rf_item['url'] ); ?>"<?php echo rf_new_tab( $rf_item['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $rf_item['title'] ); ?></a>
						<?php endforeach; ?>
					</nav>
				</div>
				<div class="lg:col-span-2 flex flex-col gap-space-sm">
					<h3 class="font-headline-sm text-headline-sm text-primary font-medium mb-space-xs">無障礙與支援</h3>
					<div class="flex flex-col gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
						<span class="flex items-center gap-space-xs"><?php echo rf_icon( 'phone_in_talk', 'text-[18px] text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>利民精神健康熱線</span>
						<span class="flex items-center gap-space-xs"><?php echo rf_icon( 'accessibility_new', 'text-[18px] text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>無障礙網頁設計</span>
						<span class="flex items-center gap-space-xs"><?php echo rf_icon( 'hearing', 'text-[18px] text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>支援讀屏輔助</span>
					</div>
				</div>
			</div>
			<div class="pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md font-body-sm text-body-sm text-on-surface-variant/80">
				<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> 利民會 Richmond Fellowship of Hong Kong. 版權所有。依據香港法例註冊之慈善機構。</p>
				<?php if ( $rf_legal ) : ?>
					<div class="flex items-center gap-space-md">
						<?php foreach ( $rf_legal as $rf_item ) : ?>
							<a class="hover:text-on-surface transition-colors" href="<?php echo esc_url( $rf_item['url'] ); ?>"<?php echo rf_new_tab( $rf_item['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $rf_item['title'] ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</footer>
	<?php wp_footer(); ?>
</body>

</html>
