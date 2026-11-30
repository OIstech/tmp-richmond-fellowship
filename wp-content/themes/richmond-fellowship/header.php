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
						<a class="font-label-lg text-label-lg text-primary font-semibold transition-colors" aria-current="page" href="<?php echo esc_url( $rf_item['url'] ); ?>"><?php echo esc_html( $rf_item['title'] ); ?></a>
					<?php else : ?>
						<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" href="<?php echo esc_url( $rf_item['url'] ); ?>"><?php echo esc_html( $rf_item['title'] ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
			<div class="flex items-center gap-space-md">
				<a class="inline-flex items-center gap-space-xs rounded-full bg-primary px-space-lg py-space-sm font-label-lg text-label-lg text-on-primary shadow-[0_4px_16px_rgba(36,33,31,0.16)] hover:bg-primary-container hover:text-on-primary transition-all" href="<?php echo esc_url( rf_link( 'donate' ) ); ?>"<?php echo rf_new_tab( rf_link( 'donate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo rf_icon( 'volunteer_activism', 'text-[18px] text-on-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>支持復元同行</span>
				</a>
			</div>
		</div>
	</header>
	<main id="main" class="relative w-full pt-20 bg-surface min-h-[calc(100vh-20rem)]">
