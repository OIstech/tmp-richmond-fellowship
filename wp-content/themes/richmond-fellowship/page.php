<?php
/**
 * A standard page (e.g. 私隱政策, 認識利民會): same layout as a story, without the story details.
 *
 * @package richmond-fellowship
 */

get_header();
get_template_part( 'template-parts/background', 'simple' );

while ( have_posts() ) :
	the_post();
	?>
		<div class="relative z-10 w-full">
			<article>
				<header class="max-w-[760px] mx-auto px-gutter pt-space-2xl pb-space-lg text-center">
					<h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-on-surface"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="max-w-[1040px] mx-auto px-gutter">
						<div class="aspect-[16/9] md:aspect-[21/9] w-full overflow-hidden rounded-2xl bg-surface-container">
							<?php the_post_thumbnail( 'rf-hero', array( 'class' => 'w-full h-full object-cover' ) ); ?>
						</div>
					</div>
				<?php endif; ?>
				<div class="rf-content max-w-[680px] mx-auto px-gutter py-space-2xl font-body-lg text-body-lg text-on-surface">
					<?php the_content(); ?>
				</div>
			</article>
		</div>
	<?php
endwhile;

get_footer();
