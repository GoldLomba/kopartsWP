<?php
/**
 * Бренды (перенос Brands.tsx).
 */
$brands = array(
	array(
		'name'    => 'Daewoo',
		'color'   => '#0f2c63',
		'models'  => array( 'Matiz', 'Nexia', 'Lanos', 'Espero', 'Tico' ),
		'engines' => 'F8CV, A15SMS, A15MF, G15MF',
		'count'   => '20+ моторов',
	),
	array(
		'name'    => 'Hyundai',
		'color'   => '#002c5f',
		'models'  => array( 'Solaris', 'Accent', 'Getz', 'Elantra', 'Sonata', 'Tucson' ),
		'engines' => 'G4EE, G4FA, G4FC, G4FG, G4KD, D4EA',
		'count'   => '30+ моторов',
	),
	array(
		'name'    => 'KIA',
		'color'   => '#bb162b',
		'models'  => array( 'Rio', 'Cerato', 'Spectra', 'Sportage', 'Optima', 'Sorento' ),
		'engines' => 'G4EE, G4FA, G4FC, G4FG, G4KD, D4HB',
		'count'   => '30+ моторов',
	),
);
?>
<section id="brands" class="bg-bg-light py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-10">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Бренды, с которыми мы работаем</h2>
			<p class="text-text-secondary mt-3">Новые двигатели для трёх ведущих корейских марок</p>
		</div>

		<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php foreach ( $brands as $b ) : ?>
				<div class="bg-white border border-border rounded-2xl p-7 hover:shadow-md transition-shadow">
					<div class="flex items-center gap-3 mb-4">
						<div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-extrabold text-lg" style="background-color: <?php echo esc_attr( $b['color'] ); ?>;">
							<?php echo esc_html( mb_substr( $b['name'], 0, 1 ) ); ?>
						</div>
						<div>
							<h3 class="text-xl font-extrabold text-text"><?php echo esc_html( $b['name'] ); ?></h3>
							<p class="text-xs text-text-secondary"><?php echo esc_html( $b['count'] ); ?></p>
						</div>
					</div>

					<div class="mb-4">
						<p class="text-xs text-text-secondary uppercase tracking-wide font-semibold mb-2">Популярные модели</p>
						<div class="flex flex-wrap gap-1.5">
							<?php foreach ( $b['models'] as $m ) : ?>
								<span class="bg-bg-light text-text text-xs font-medium px-2.5 py-1 rounded-md border border-border"><?php echo esc_html( $m ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>

					<div>
						<p class="text-xs text-text-secondary uppercase tracking-wide font-semibold mb-2">Двигатели в наличии</p>
						<p class="text-sm font-semibold text-text"><?php echo esc_html( $b['engines'] ); ?></p>
					</div>

					<a href="#products" class="inline-flex items-center justify-center gap-1.5 mt-5 w-full bg-primary text-white text-sm font-bold px-4 py-2.5 rounded-lg hover:bg-primary-dark transition">
						Заказать двигатель
						<?php echo koparts_icon_chevron_right( 'w-4 h-4' ); ?>
					</a>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- CTA-полоса -->
		<div class="mt-10 bg-white border border-border rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-center gap-5 md:gap-6">
			<div class="flex-1 text-center md:text-left">
				<h3 class="text-lg md:text-xl font-extrabold text-text">Не нашли свою марку или модель?</h3>
				<p class="text-sm text-text-secondary mt-1">Подберём двигатель под ваш VIN — пишите в любой удобный мессенджер</p>
			</div>
			<div class="flex flex-wrap gap-2 justify-center">
				<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition text-sm">
					<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
					Позвонить
				</a>
				<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-border text-text font-semibold px-5 py-2.5 rounded-lg hover:border-[#0088cc] hover:text-[#0088cc] transition text-sm">
					<?php echo koparts_icon_telegram( 'w-4 h-4 text-[#0088cc]' ); ?>
					Telegram
				</a>
				<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-border text-text font-semibold px-5 py-2.5 rounded-lg hover:border-primary hover:text-primary transition text-sm">
					<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
					MAX
				</a>
			</div>
		</div>
	</div>
</section>
