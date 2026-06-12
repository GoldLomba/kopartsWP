<?php
/**
 * Обычная страница (privacy, oferta и др.) — перенос PrivacyPage/OfertaPage.
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="bg-white py-10 md:py-16">
		<div class="max-w-3xl mx-auto px-4">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-sm text-primary hover:underline mb-6 inline-block">← Вернуться на главную</a>

			<h1 class="text-2xl md:text-3xl font-extrabold text-text mb-6"><?php the_title(); ?></h1>

			<div class="legal-content max-w-none text-text-secondary">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
