<?php
/**
 * Базовый шаблон-фолбэк.
 */
get_header();
?>
<section class="bg-white py-10 md:py-16">
	<div class="max-w-3xl mx-auto px-4">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article class="mb-10">
					<h1 class="text-2xl md:text-3xl font-extrabold text-text mb-6"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
					<div class="blog-content"><?php the_content(); ?></div>
				</article>
				<?php
			endwhile;
		else :
			?>
			<p class="text-text-secondary">Ничего не найдено.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
