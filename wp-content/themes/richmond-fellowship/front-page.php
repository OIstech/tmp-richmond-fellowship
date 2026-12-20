<?php
/**
 * Homepage: hero, three latest stories per category, wishes wall and the support section.
 *
 * @package richmond-fellowship
 */

get_header();
get_template_part( 'template-parts/background', 'home' );

$rf_hero_id  = (int) get_theme_mod( 'rf_hero_image' );
$rf_hero_alt = '插畫：兩位朋友並肩坐在湖邊草坡，遠眺雪山與晨光，櫻花枝輕輕垂下。';
$rf_hero_cls = 'w-full h-full object-cover object-center transform scale-[1.01] hover:scale-[1.02] transition-transform duration-700 ease-out';
?>
		<div class="relative z-10 flex flex-col w-full">
			<!-- Hero banner -->
			<section class="relative w-full max-w-[1240px] mx-auto px-gutter pt-space-md">
				<h1 class="sr-only"><?php bloginfo( 'name' ); ?> <?php bloginfo( 'description' ); ?></h1>
				<div class="relative w-full rounded-2xl overflow-hidden shadow-[0_12px_40px_-8px_rgba(36,33,31,0.12)] bg-surface-container-lowest">
					<div class="relative w-full aspect-[16/9] md:aspect-[21/10] max-h-[580px] overflow-hidden bg-surface-container-low">
						<?php if ( $rf_hero_id && wp_attachment_is_image( $rf_hero_id ) ) : ?>
							<?php
							echo wp_get_attachment_image(
								$rf_hero_id,
								'rf-hero',
								false,
								array(
									'class'         => $rf_hero_cls,
									'loading'       => 'eager',
									'fetchpriority' => 'high',
								)
							);
							?>
						<?php else : ?>
							<img alt="<?php echo esc_attr( $rf_hero_alt ); ?>" class="<?php echo esc_attr( $rf_hero_cls ); ?>" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpeg' ); ?>" fetchpriority="high">
						<?php endif; ?>
					</div>
				</div>
			</section>

			<?php
			// One section per story category, three latest stories each.
			$rf_first = true;
			foreach ( rf_story_categories() as $rf_term ) :
				$rf_stories = new WP_Query(
					array(
						'cat'                 => $rf_term->term_id,
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				if ( ! $rf_stories->have_posts() ) {
					continue;
				}
				$rf_tagline = rf_category_tagline( $rf_term );
				?>
				<section class="w-full max-w-[1240px] mx-auto px-gutter <?php echo $rf_first ? 'py-space-2xl' : 'pb-space-2xl'; ?>" id="<?php echo esc_attr( 'stories-' . $rf_term->slug ); ?>">
					<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl gap-space-sm">
						<div>
							<h2 class="font-headline-lg text-headline-lg text-primary"><?php echo esc_html( $rf_term->name ); ?></h2>
							<?php if ( $rf_tagline ) : ?>
								<p class="font-body-md text-body-md text-on-surface-variant mt-1"><?php echo esc_html( $rf_tagline ); ?></p>
							<?php endif; ?>
						</div>
						<a class="inline-flex items-center gap-1 text-primary hover:text-on-surface font-label-lg text-label-lg" href="<?php echo esc_url( get_category_link( $rf_term ) ); ?>">
							查看所有<span class="sr-only"><?php echo esc_html( $rf_term->name ); ?></span> <?php echo rf_icon( 'arrow_forward', 'text-[18px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
					<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
						<?php
						$rf_index = 0;
						while ( $rf_stories->have_posts() ) {
							$rf_stories->the_post();
							get_template_part( 'template-parts/card', null, array( 'index' => $rf_index++ ) );
						}
						wp_reset_postdata();
						?>
					</div>
				</section>
				<?php
				$rf_first = false;
			endforeach;

			// 同路人寄語牆: published notes, newest first.
			$rf_wishes = new WP_Query(
				array(
					'post_type'      => 'rf_wish',
					'posts_per_page' => 8,
					'no_found_rows'  => true,
				)
			);
			// Star colours from the client design (RFHK_Star_Memo); they repeat every five stars.
			$rf_star_colors = array( '#ffe5d6', '#deeee4', '#dfedf8', '#fff0c8', '#f4e1eb' );
			?>
			<section class="w-full py-space-2xl scroll-mt-20" id="wishes">
				<div class="max-w-[1240px] mx-auto px-gutter">
					<div class="bg-surface-container-lowest rounded-3xl p-space-lg md:p-space-xl shadow-[0_8px_32px_rgba(36,33,31,0.05)]">
						<div class="text-center max-w-xl mx-auto mb-space-xl">
							<div class="w-10 h-10 rounded-full bg-secondary-fixed/50 mx-auto flex items-center justify-center text-secondary mb-2">
								<?php echo rf_icon( 'favorite', 'text-[22px]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<h2 class="font-headline-lg text-headline-lg text-primary">同路人寄語牆</h2>
							<p class="font-body-md text-body-md text-on-surface-variant mt-1">
								你的故事，也可能成為別人的一點力量<br>
								每個人都有自己的故事，而每個故事都值得被聆聽及尊重
							</p>
						</div>
						<?php if ( $rf_wishes->have_posts() ) : ?>
							<ul class="rf-stars" id="wishes-wall">
								<?php
								$rf_index = 0;
								while ( $rf_wishes->have_posts() ) :
									$rf_wishes->the_post();
									$rf_message = trim( wp_strip_all_tags( get_the_content() ) );
									// Editors may or may not type the quote marks themselves.
									$rf_message = '「' . trim( $rf_message, "「」 \t\n\r" ) . '」';
									$rf_color   = $rf_star_colors[ $rf_index % count( $rf_star_colors ) ];
									?>
									<li>
										<button type="button" class="rf-star" data-rf-wish
											style="--c: <?php echo esc_attr( $rf_color ); ?>; --delay: -<?php echo (int) $rf_index; ?>s"
											data-message="<?php echo esc_attr( $rf_message ); ?>" data-name="<?php echo esc_attr( get_the_title() ); ?>"
											aria-label="<?php echo esc_attr( '閱讀寄語：' . $rf_message ); ?>">
											<span class="rf-star__shape"><span class="rf-star__text"><?php echo esc_html( $rf_message ); ?></span></span>
										</button>
									</li>
									<?php
									++$rf_index;
								endwhile;
								wp_reset_postdata();
								?>
							</ul>
							<p class="text-center font-body-sm text-body-sm text-on-surface-variant mt-space-md">✧ 點擊星星，翻轉放大閱讀完整寄語</p>
							<dialog id="wish-dialog" class="rf-wish-card" aria-label="同路人寄語">
								<button type="button" class="rf-wish-card__close" aria-label="關閉" data-rf-wish-close>&times;</button>
								<p class="rf-wish-card__message" data-rf-wish-message></p>
								<p class="rf-wish-card__name" data-rf-wish-name></p>
							</dialog>
						<?php endif; ?>
					</div>
				</div>
			</section>

		<!-- Community Impact & Donation CTA (社區同行與支持) -->
		<section class="w-full text-on-surface border-t border-outline-variant/50 py-space-2xl relative overflow-hidden">
			<div class="max-w-[1240px] mx-auto px-gutter relative z-10">
				<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
					<!-- Impact Highlights -->
					<div class="lg:col-span-7">
						<span
							class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm mb-space-sm">
							<span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
							守護香港社區心理健康
						</span>
						<h2 class="font-headline-lg text-headline-lg text-on-surface mb-space-sm leading-tight">
							讓一份及時的支持，化為另一段復元生命的溫暖起點。
						</h2>
						<p class="font-body-md text-body-md text-on-surface-variant max-w-xl mb-space-lg">
							利民會致力於讓精神復元人士擁有平等尊嚴的社區生活。您的每一筆捐助，都將直接支持照顧者喘息計劃及日間訓練小組。
						</p>
						<div class="grid grid-cols-3 gap-space-md pt-space-xs border-t-0">
							<div class="bg-surface-container-low rounded-xl p-3.5">
								<span
									class="font-display-lg text-[28px] md:text-[32px] leading-none font-semibold text-secondary">28,000+</span>
								<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">每年受惠精神復元人士及照顧者人次</p>
							</div>
							<div class="bg-surface-container-low rounded-xl p-3.5">
								<span
									class="font-display-lg text-[28px] md:text-[32px] leading-none font-semibold text-secondary">500+</span>
								<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">每年社區精神健康教育活動</p>
							</div>
							<div class="bg-surface-container-low rounded-xl p-3.5">
								<span
									class="font-display-lg text-[28px] md:text-[32px] leading-none font-semibold text-secondary">2,700+</span>
								<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">每年提供家屬支援</p>
							</div>
						</div>
					</div>
					<!-- Combined Action Card: 求助 / 捐款 / 了解更多 / 分享故事 -->
					<div
						class="lg:col-span-5 bg-surface-container-lowest text-on-surface rounded-3xl p-space-lg md:p-space-xl border border-outline-variant/60 shadow-[0_8px_32px_rgba(36,33,31,0.05)]">
						<h3 class="font-headline-sm text-headline-sm text-primary mb-1">與我們同行</h3>
						<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
							無論你需要支援、想伸出援手，還是想說一聲謝謝，都可以從這裡開始。
						</p>
						<div class="grid grid-cols-2 gap-3">
							<a href="<?php echo esc_url( rf_link( 'help' ) ); ?>"<?php echo rf_new_tab( rf_link( 'help' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								class="group col-span-2 flex items-center gap-3 rounded-2xl bg-primary text-on-primary px-4 py-3.5 shadow-[0_4px_16px_rgba(177,79,54,0.22)] hover:bg-primary-container transition-colors">
								<span class="w-10 h-10 shrink-0 rounded-full bg-white/15 flex items-center justify-center">
									<span class="material-symbols-outlined text-[22px]">support_agent</span>
								</span>
								<span class="flex-1 min-w-0">
									<span class="block font-label-lg text-[16px] font-semibold">求助</span>
									<span class="block font-body-sm text-body-sm text-on-primary/80">需要有人聆聽？我們在這裡</span>
								</span>
								<span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-0.5">arrow_forward</span>
							</a>
							<a href="<?php echo esc_url( rf_link( 'donate' ) ); ?>"<?php echo rf_new_tab( rf_link( 'donate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								class="group flex flex-col gap-2 rounded-2xl bg-secondary-fixed text-on-secondary-fixed-variant p-4 hover:bg-secondary-container transition-colors">
								<span class="material-symbols-outlined text-[24px]">volunteer_activism</span>
								<span class="font-label-lg text-label-lg font-semibold">捐款</span>
								<span class="font-body-sm text-[12px] leading-snug opacity-80">支持復元及照顧者服務</span>
							</a>
							<a href="<?php echo esc_url( rf_link( 'learn' ) ); ?>"<?php echo rf_new_tab( rf_link( 'learn' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								class="group flex flex-col gap-2 rounded-2xl bg-tertiary-fixed text-on-tertiary-fixed-variant p-4 hover:bg-tertiary-fixed-dim/60 transition-colors">
								<span class="material-symbols-outlined text-[24px]">info</span>
								<span class="font-label-lg text-label-lg font-semibold">了解更多</span>
								<span class="font-body-sm text-[12px] leading-snug opacity-80">認識利民會的服務</span>
							</a>
							<?php if ( '#' !== rf_link( 'share' ) ) : // External form set in the Customizer. ?>
							<a href="<?php echo esc_url( rf_link( 'share' ) ); ?>"<?php echo rf_new_tab( rf_link( 'share' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								class="group col-span-2 flex items-center gap-3 rounded-2xl border border-dashed border-primary/40 bg-primary-fixed/40 text-on-primary-fixed-variant px-4 py-3 hover:bg-primary-fixed/70 transition-colors text-left">
								<span class="material-symbols-outlined text-[22px]">edit_note</span>
								<span class="flex-1 min-w-0">
									<span class="block font-label-lg text-label-lg font-semibold">分享故事</span>
									<span class="block font-body-sm text-[12px] opacity-80">留下一句感謝或鼓勵的說話</span>
								</span>
								<span class="material-symbols-outlined text-[20px]">add</span>
							<span class="sr-only">（在新視窗開啟）</span></a>
							<?php else : ?>
							<button type="button" data-rf-story-open
								class="group col-span-2 flex items-center gap-3 rounded-2xl border border-dashed border-primary/40 bg-primary-fixed/40 text-on-primary-fixed-variant px-4 py-3 hover:bg-primary-fixed/70 transition-colors text-left">
								<span class="material-symbols-outlined text-[22px]">edit_note</span>
								<span class="flex-1 min-w-0">
									<span class="block font-label-lg text-label-lg font-semibold">分享故事</span>
									<span class="block font-body-sm text-[12px] opacity-80">留下一句感謝或鼓勵的說話</span>
								</span>
								<span class="material-symbols-outlined text-[20px]">add</span>
							</button>
							<?php endif; ?>
						</div>
						<div class="mt-space-md pt-space-md border-t border-outline-variant/50 font-label-sm text-label-sm text-on-surface-variant text-center space-y-0.5">
							<p>港幣 $100 以上捐款憑收據可申請香港稅務寬免</p>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- 分享故事 Popup Form -->
		<dialog id="story-dialog"
			class="w-[calc(100%-2rem)] max-w-md rounded-3xl p-0 bg-surface-container-lowest text-on-surface shadow-[0_24px_64px_rgba(36,33,31,0.24)] backdrop:bg-on-surface/40 backdrop:backdrop-blur-sm">
			<form id="story-form" method="post" class="p-space-lg md:p-space-xl">
				<div class="flex items-start justify-between gap-4 mb-space-md">
					<div>
						<h3 class="font-headline-sm text-headline-sm text-primary">分享故事</h3>
						<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">寫下一句感謝或鼓勵，給正在路上的同路人。</p>
					</div>
					<button type="button" data-rf-story-close aria-label="關閉"
						class="w-9 h-9 shrink-0 rounded-full hover:bg-surface-container flex items-center justify-center text-on-surface-variant">
						<span class="material-symbols-outlined text-[20px]">close</span>
					</button>
				</div>
				<div id="story-fields" class="space-y-space-md">
					<label class="block">
						<span class="block font-label-lg text-label-lg mb-1.5">名字</span>
						<input name="name" required maxlength="30" autocomplete="nickname" placeholder="例如：沙田 小鳥"
							class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body-md text-body-md focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
					</label>
					<label class="block">
						<span class="flex items-baseline justify-between mb-1.5">
							<span class="font-label-lg text-label-lg">感謝說話</span>
							<span id="story-count" class="font-label-sm text-label-sm text-on-surface-variant">0 / 50</span>
						</span>
						<textarea name="message" required maxlength="50" rows="3" placeholder="想對誰說聲謝謝？"
							class="w-full resize-none rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body-md text-body-md focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"></textarea>
					</label>
					<!-- Honeypot: hidden from visitors, bots tend to fill it -->
					<div class="hidden" aria-hidden="true">
						<label>Website <input name="website" tabindex="-1" autocomplete="off"></label>
					</div>
					<p id="story-error" class="hidden font-body-sm text-body-sm text-error" role="alert"></p>
					<button type="submit"
						class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-primary text-on-primary hover:bg-primary-container font-label-lg text-label-lg py-3 transition-colors">
						<span class="material-symbols-outlined text-[18px]">send</span>
						送出
					</button>
				</div>
				<div id="story-thanks" class="hidden text-center py-space-md">
					<div class="w-12 h-12 rounded-full bg-secondary-fixed text-secondary mx-auto flex items-center justify-center mb-2">
						<span class="material-symbols-outlined">favorite</span>
					</div>
					<p class="font-headline-sm text-headline-sm text-on-surface">謝謝你的分享</p>
					<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">你的說話會成為別人的一點力量。</p>
					<button type="button" data-rf-story-close
						class="mt-space-md inline-flex items-center justify-center rounded-full border border-outline-variant px-6 py-2 font-label-lg text-label-lg hover:bg-surface-container">
						關閉
					</button>
				</div>
			</form>
		</dialog>
		</div>
<?php
get_footer();
