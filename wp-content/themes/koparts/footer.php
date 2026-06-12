</main>

<footer class="bg-white border-t border-border py-8 pb-24">
	<div class="max-w-6xl mx-auto px-4">
		<div class="flex flex-col md:flex-row items-center justify-between gap-4">
			<div class="flex items-center">
				<img src="<?php echo esc_url( koparts_asset( 'img/logo.jpg' ) ); ?>" alt="KO PARTS" class="h-8 w-auto object-contain" />
			</div>

			<p class="text-xs text-text-secondary text-center">
				© <?php echo esc_html( date_i18n( 'Y' ) ); ?> KO PARTS. Новые двигатели Daewoo, Hyundai, KIA. Все права защищены.
			</p>

			<div class="flex items-center gap-4 text-xs text-text-secondary">
				<span>Доставка: Москва, вся Россия</span>
			</div>
		</div>

		<div class="mt-4 pt-4 border-t border-border text-center flex flex-wrap justify-center gap-x-6 gap-y-2">
			<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="text-xs text-text-secondary hover:text-primary transition underline underline-offset-2">Блог</a>
			<a href="<?php echo esc_url( home_url( '/oferta/' ) ); ?>" class="text-xs text-text-secondary hover:text-primary transition underline underline-offset-2">Договор-оферта</a>
			<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" class="text-xs text-text-secondary hover:text-primary transition underline underline-offset-2">Политика конфиденциальности</a>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/sticky-cta' ); ?>

<?php wp_footer(); ?>
</body>
</html>
