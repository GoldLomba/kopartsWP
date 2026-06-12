<?php
/**
 * Статья блога (перенос BlogArticlePage.tsx).
 */
get_header();

while ( have_posts() ) :
	the_post();
	$engine_slug = get_post_meta( get_the_ID(), '_kp_engine_slug', true );
	$engine_code = get_post_meta( get_the_ID(), '_kp_engine_code', true );
	$engine      = $engine_slug ? koparts_find_engine( $engine_slug ) : null;
	$tags        = get_the_tags();
	?>
	<section class="bg-white py-10 md:py-16">
		<div class="max-w-3xl mx-auto px-4">
			<!-- Назад -->
			<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="inline-flex items-center gap-1.5 text-sm text-text-secondary hover:text-primary transition mb-8">
				<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
				Назад к статьям
			</a>

			<!-- Метаданные -->
			<div class="flex flex-wrap items-center gap-3 mb-4">
				<?php if ( $tags ) : ?>
					<?php foreach ( $tags as $tag ) : ?>
						<span class="bg-primary/10 text-primary text-xs font-bold px-2.5 py-1 rounded-md"><?php echo esc_html( $tag->name ); ?></span>
					<?php endforeach; ?>
				<?php endif; ?>
				<time class="text-xs text-text-secondary ml-auto"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
			</div>

			<!-- Заголовок -->
			<h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-text leading-tight mb-6"><?php the_title(); ?></h1>

			<!-- Лид -->
			<?php if ( has_excerpt() ) : ?>
				<p class="text-base md:text-lg text-text font-medium mb-8 border-l-4 border-primary pl-4 bg-bg-light py-3 pr-4 rounded-r-xl">
					<?php echo esc_html( get_the_excerpt() ); ?>
				</p>
			<?php endif; ?>

			<!-- Контент -->
			<div class="blog-content">
				<?php the_content(); ?>
			</div>

			<?php if ( $engine_slug ) : ?>
				<?php
				$cta_code  = $engine_code ? $engine_code : mb_strtoupper( $engine_slug );
				$cta_price = $engine ? $engine['price'] : '85 000 ₽';
				$cta_url   = $engine ? $engine['url'] : home_url( '/engines/' . $engine_slug . '/' );
				?>
				<!-- CTA-блок -->
				<section class="bg-gradient-to-r from-primary-dark to-primary rounded-2xl p-8 md:p-10 mt-12 text-center relative overflow-hidden shadow-xl shadow-primary/20">
					<div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 20% 30%, white 0%, transparent 50%), radial-gradient(circle at 80% 70%, white 0%, transparent 45%);"></div>

					<div class="relative">
						<div class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-full mb-4 uppercase tracking-wide">
							<span class="w-1.5 h-1.5 bg-green rounded-full animate-pulse"></span>
							В наличии на складе
						</div>

						<h3 class="text-2xl md:text-3xl font-extrabold text-white leading-tight">Нужен новый двигатель <?php echo esc_html( $cta_code ); ?>?</h3>
						<p class="text-white/85 mt-3 max-w-lg mx-auto">
							Новый, в заводской упаковке. Гарантия 6 месяцев. Отгружаем в день заказа.
							Доставка по всей России бесплатно.
						</p>

						<div class="flex flex-col sm:flex-row gap-3 justify-center mt-8">
							<a href="<?php echo esc_url( $cta_url ); ?>" class="inline-flex items-center justify-center gap-2 bg-white text-primary font-bold px-7 py-3.5 rounded-xl hover:bg-bg-light transition text-base shadow-lg shadow-black/20">
								<?php echo koparts_icon_cart( 'w-5 h-5', '2' ); ?>
								Купить сейчас от <?php echo esc_html( $cta_price ); ?>
							</a>
							<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-7 py-3.5 rounded-xl hover:bg-white/15 transition text-base">
								<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
								Позвонить
							</a>
							<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-7 py-3.5 rounded-xl hover:bg-white/15 transition text-base">
								<?php echo koparts_icon_telegram( 'w-5 h-5' ); ?>
								Telegram
							</a>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
