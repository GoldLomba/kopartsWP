<?php
/**
 * Каталог двигателей (перенос Products.tsx). Поиск фильтрует карточки на клиенте.
 */
$engines = koparts_engines();
?>
<section id="products" class="bg-white py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-8">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Каталог двигателей</h2>
			<p class="text-text-secondary mt-3 max-w-2xl mx-auto">
				Только новые моторы Daewoo, Hyundai и KIA — все в наличии на складе в Москве. Цены указаны без навесного оборудования.
			</p>
		</div>

		<!-- Поиск -->
		<div class="max-w-md mx-auto mb-10">
			<div class="relative">
				<svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
				<input
					type="text"
					id="kp-product-search"
					placeholder="Поиск по коду, марке или модели..."
					class="w-full pl-10 pr-10 py-3 border border-border rounded-xl bg-bg-light text-sm text-text placeholder:text-text-secondary focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition"
				/>
				<button id="kp-product-search-clear" class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 hidden items-center justify-center text-text-secondary hover:text-text transition" aria-label="Очистить поиск">
					<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
				</button>
			</div>
			<p id="kp-product-search-count" class="text-xs text-text-secondary mt-2 text-center hidden"></p>
		</div>

		<div id="kp-products-empty" class="text-center py-12 hidden">
			<p class="text-text-secondary text-lg">Ничего не найдено</p>
			<p class="text-text-secondary text-sm mt-2">Попробуйте изменить поисковый запрос</p>
		</div>

		<div id="kp-products-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
			<?php foreach ( $engines as $p ) : ?>
				<?php
				$search_blob = mb_strtolower( $p['code'] . ' ' . $p['title'] . ' ' . $p['brand'] . ' ' . $p['subtitle'] . ' ' . implode( ' ', $p['fits'] ) );
				?>
				<article class="border border-border rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-shadow flex flex-col" data-search="<?php echo esc_attr( $search_blob ); ?>">
					<a href="<?php echo esc_url( $p['url'] ); ?>" aria-label="Подробнее о <?php echo esc_attr( $p['title'] ); ?>" class="relative h-48 flex items-center justify-center bg-bg-light block group overflow-hidden">
						<span class="absolute top-3 left-3 bg-white text-xs font-bold px-2.5 py-1 rounded-md border border-border shadow-sm" style="color: <?php echo esc_attr( $p['brandColor'] ); ?>;">
							<?php echo esc_html( $p['brand'] ); ?>
						</span>
						<span class="absolute top-3 right-3 bg-accent text-white text-xs font-bold px-2.5 py-1 rounded-md">Новый</span>
						<img src="<?php echo esc_url( koparts_engine_image( $p['code'] ) ); ?>" alt="Двигатель <?php echo esc_attr( $p['code'] ); ?>" loading="lazy" class="w-full h-full max-h-44 object-contain px-4 py-3 transition-transform duration-300 group-hover:scale-105" />
						<span class="absolute inset-0 bg-black/0 group-hover:bg-black/[0.03] transition-colors"></span>
					</a>

					<div class="p-6 flex flex-col flex-1">
						<h3 class="text-lg font-extrabold text-text">
							<a href="<?php echo esc_url( $p['url'] ); ?>" class="hover:text-primary transition"><?php echo esc_html( $p['title'] ); ?></a>
						</h3>
						<p class="text-sm text-text-secondary mt-1"><?php echo esc_html( $p['subtitle'] ); ?></p>

						<p class="text-2xl font-extrabold text-primary mt-4"><?php echo esc_html( $p['price'] ); ?></p>

						<ul class="mt-4 space-y-2 text-sm text-text-secondary flex-1">
							<?php foreach ( $p['features'] as $f ) : ?>
								<li class="flex items-start gap-2">
									<?php echo koparts_icon_check( 'w-4 h-4 text-green flex-shrink-0 mt-0.5' ); ?>
									<span><?php echo esc_html( $f ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="mt-5">
							<p class="text-xs text-text-secondary uppercase tracking-wide font-semibold mb-2">Подходит на</p>
							<div class="flex flex-wrap gap-1.5">
								<?php foreach ( $p['fits'] as $f ) : ?>
									<span class="bg-yellow-50 text-yellow-800 border border-yellow-200 text-xs font-medium px-2.5 py-1 rounded-md"><?php echo esc_html( $f ); ?></span>
								<?php endforeach; ?>
							</div>
						</div>

						<a href="<?php echo esc_url( $p['url'] ); ?>" class="inline-flex items-center gap-1 mt-5 text-sm font-semibold text-primary hover:text-primary-dark transition">
							Подробнее о двигателе
							<?php echo koparts_icon_chevron_right( 'w-4 h-4' ); ?>
						</a>

						<div class="mt-6 flex gap-2">
							<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="flex-1 inline-flex items-center justify-center gap-1.5 bg-primary text-white text-sm font-semibold px-3 py-2.5 rounded-lg hover:bg-primary-dark transition">
								<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
								Позвонить
							</a>
							<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-border text-[#0088cc] hover:border-[#0088cc] transition">
								<?php echo koparts_icon_telegram( 'w-5 h-5' ); ?>
							</a>
							<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" aria-label="MAX" class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-border hover:border-primary transition">
								<?php echo koparts_max_icon( 'w-6 h-6 rounded' ); ?>
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<!-- Помощь с подбором -->
		<div class="mt-12 max-w-3xl mx-auto bg-bg-light border border-border rounded-2xl p-6 md:p-8 text-center">
			<h3 class="text-xl font-extrabold text-text">Не нашли свой двигатель?</h3>
			<p class="text-text-secondary mt-2 text-sm md:text-base">
				Пришлите VIN или фото шильдика мотора — подберём нужную модификацию из 80+ новых позиций на
				складе или под заказ напрямую с завода Hyundai-Kia / GM Korea (срок 2–4 недели).
			</p>
			<div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
				<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-6 py-3 rounded-xl hover:bg-primary-dark transition">
					Позвонить менеджеру
				</a>
				<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-6 py-3 rounded-xl hover:border-primary hover:text-primary transition">
					Написать в Telegram
				</a>
				<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-6 py-3 rounded-xl hover:border-primary hover:text-primary transition">
					<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
					Написать в MAX
				</a>
			</div>
		</div>
	</div>
</section>
