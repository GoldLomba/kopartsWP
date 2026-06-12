<?php
/**
 * Список статей блога (перенос BlogPage.tsx).
 */
get_header();
?>
<section class="bg-bg-light py-12 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-12">
			<h1 class="text-3xl md:text-4xl font-extrabold text-text">Полезные статьи о двигателях</h1>
			<p class="text-text-secondary mt-3 max-w-2xl mx-auto">
				Советы по эксплуатации, диагностике и замене двигателей Daewoo, Hyundai и KIA.
				Только проверенная информация от наших специалистов.
			</p>
		</div>

		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php
				$engine_code = get_post_meta( get_the_ID(), '_kp_engine_code', true );
				$tags        = get_the_tags();
				?>
				<article class="bg-white border border-border rounded-2xl overflow-hidden hover:shadow-lg transition-shadow flex flex-col">
					<div class="bg-gradient-to-br from-primary/10 to-accent/10 h-40 flex items-center justify-center">
						<span class="text-5xl opacity-30"><?php echo esc_html( $engine_code ? $engine_code : '📝' ); ?></span>
					</div>

					<div class="p-5 md:p-6 flex flex-col flex-1">
						<?php if ( $tags ) : ?>
							<div class="flex flex-wrap gap-1.5 mb-3">
								<?php foreach ( $tags as $tag ) : ?>
									<span class="bg-primary/10 text-primary text-xs font-bold px-2.5 py-1 rounded-md"><?php echo esc_html( $tag->name ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<h2 class="text-lg font-extrabold text-text leading-snug">
							<a href="<?php the_permalink(); ?>" class="hover:text-primary transition-colors"><?php the_title(); ?></a>
						</h2>

						<p class="text-sm text-text-secondary mt-2 flex-1 line-clamp-3"><?php echo esc_html( get_the_excerpt() ); ?></p>

						<div class="mt-4 pt-4 border-t border-border flex items-center justify-between">
							<time class="text-xs text-text-secondary"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
							<a href="<?php the_permalink(); ?>" class="inline-flex items-center gap-1.5 text-primary font-semibold text-sm hover:text-primary-dark transition">
								Читать
								<?php echo koparts_icon_chevron_right( 'w-4 h-4' ); ?>
							</a>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '←', 'next_text' => '→', 'class' => 'mt-10' ) ); ?>
	</div>
</section>
<?php get_footer(); ?>
