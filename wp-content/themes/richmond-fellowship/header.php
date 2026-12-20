<?php
/**
 * Site header.
 *
 * @package richmond-fellowship
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-surface font-body-md text-on-surface antialiased selection:bg-primary-fixed selection:text-on-primary-fixed' ); ?>>
	<?php wp_body_open(); ?>
	<a class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[60] focus:rounded-full focus:bg-primary focus:px-space-md focus:py-space-sm focus:text-on-primary" href="#main">跳至主要內容</a>
	<header class="site-header fixed top-0 left-0 right-0 z-50 bg-surface/85 backdrop-blur-xl shadow-[0_4px_24px_rgba(36,33,31,0.04)]">
		<div class="h-20 max-w-[1240px] mx-auto px-gutter flex items-center justify-between gap-space-md">
			<a class="flex items-center gap-space-sm group focus:outline-none" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php echo rf_logo_image( 'h-14 md:h-16 w-auto' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<div class="flex flex-col">
						<span class="font-headline-sm text-headline-sm text-primary tracking-tight font-semibold"><?php bloginfo( 'name' ); ?></span>
						<span class="font-label-sm text-label-sm text-on-surface-variant font-medium tracking-wide uppercase"><?php bloginfo( 'description' ); ?></span>
					</div>
				<?php endif; ?>
			</a>
			<nav class="hidden lg:flex items-center gap-space-lg" aria-label="主選單">
				<?php foreach ( rf_primary_nav() as $rf_item ) : ?>
					<?php if ( $rf_item['current'] ) : ?>
						<a class="font-label-lg text-[17px] leading-6 text-primary font-semibold transition-colors" aria-current="page" href="<?php echo esc_url( $rf_item['url'] ); ?>"><?php echo esc_html( $rf_item['title'] ); ?></a>
					<?php else : ?>
						<a class="font-label-lg text-[17px] leading-6 text-on-surface-variant hover:text-on-surface transition-colors" href="<?php echo esc_url( $rf_item['url'] ); ?>"><?php echo esc_html( $rf_item['title'] ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
			<div class="flex items-center gap-space-sm md:gap-space-md">
				<!-- Search: the icon opens a short search box; searching shows matching stories -->
				<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative flex items-center" data-rf-search>
					<label for="rf-search-input" class="sr-only">搜尋故事</label>
					<input id="rf-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="搜尋故事…" tabindex="-1" autocomplete="off"
						class="absolute right-0 h-10 w-0 opacity-0 pointer-events-none rounded-full border border-outline-variant bg-surface-container-lowest pl-4 pr-11 font-body-md text-body-md text-on-surface shadow-[0_4px_16px_rgba(36,33,31,0.08)] transition-all duration-300 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 [&::-webkit-search-cancel-button]:hidden"
						data-rf-search-input>
					<button type="button" aria-label="搜尋" aria-expanded="false" aria-controls="rf-search-input"
						class="relative z-10 w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors"
						data-rf-search-toggle>
						<?php echo rf_icon( 'search', 'text-[22px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</form>
				<a class="hidden lg:inline-flex items-center gap-space-xs whitespace-nowrap rounded-full bg-primary px-space-lg py-space-sm font-label-lg text-label-lg text-on-primary shadow-[0_4px_16px_rgba(36,33,31,0.16)] hover:bg-primary-container hover:text-on-primary transition-all" href="<?php echo esc_url( rf_link( 'donate' ) ); ?>"<?php echo rf_new_tab( rf_link( 'donate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo rf_icon( 'volunteer_activism', 'text-[18px] text-on-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>支持復元同行</span>
				</a>
				<!-- Menu button: phones and tablets, where the main menu and donate button live in the menu panel -->
				<button type="button" aria-label="開啟選單" aria-expanded="false" aria-controls="rf-mobile-menu"
					class="lg:hidden w-10 h-10 rounded-full flex items-center justify-center text-on-surface hover:bg-surface-container transition-colors"
					data-rf-menu-toggle>
					<?php echo rf_icon( 'menu', 'text-[24px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>
		<!-- Mobile menu panel -->
		<nav id="rf-mobile-menu" class="hidden lg:hidden border-t border-outline-variant/50 bg-surface max-h-[calc(100vh-5rem)] overflow-y-auto" aria-label="主選單" data-rf-menu>
			<div class="max-w-[1240px] mx-auto px-gutter py-space-sm flex flex-col">
				<?php foreach ( rf_primary_nav() as $rf_item ) : ?>
					<a class="flex items-center justify-between py-space-md border-b border-outline-variant/40 font-body-lg text-body-lg <?php echo $rf_item['current'] ? 'text-primary font-semibold' : 'text-on-surface'; ?>"<?php echo $rf_item['current'] ? ' aria-current="page"' : ''; ?> href="<?php echo esc_url( $rf_item['url'] ); ?>"<?php echo rf_new_tab( $rf_item['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php echo esc_html( $rf_item['title'] ); ?>
						<?php echo rf_icon( 'chevron_right', 'text-[20px] text-on-surface-variant' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
				<a class="mt-space-md mb-space-sm inline-flex items-center justify-center gap-space-xs rounded-full bg-primary px-space-lg py-space-md font-label-lg text-label-lg text-on-primary hover:bg-primary-container transition-colors" href="<?php echo esc_url( rf_link( 'donate' ) ); ?>"<?php echo rf_new_tab( rf_link( 'donate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo rf_icon( 'volunteer_activism', 'text-[18px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>支持復元同行
				</a>
			</div>
		</nav>
	</header>
	<main id="main" class="relative w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]">
