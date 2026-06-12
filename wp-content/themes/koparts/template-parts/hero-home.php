<?php
/**
 * Hero главной страницы (перенос Hero.tsx).
 */
$trust_badges = array(
	array( 'icon' => '🛡️', 'title' => 'Гарантия', 'sub' => '6 месяцев' ),
	array( 'icon' => '📋', 'title' => 'Декларация', 'sub' => 'для ГИБДД' ),
	array( 'icon' => '🚚', 'title' => 'Доставка', 'sub' => 'По всей РФ' ),
);
?>
<section class="bg-white py-12 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
			<!-- Левая часть -->
			<div class="flex-1 text-center lg:text-left">
				<div class="inline-flex items-center gap-2 bg-green/10 text-green text-sm font-semibold px-3 py-1.5 rounded-full mb-5">
					<span class="w-2 h-2 bg-green rounded-full animate-pulse"></span>
					Только новые двигатели — заводская упаковка
				</div>

				<h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-text leading-tight">
					Новые двигатели <span class="text-primary">Daewoo</span>,
					<span class="text-primary">Hyundai</span>,
					<span class="text-primary">KIA</span>
				</h1>

				<p class="text-lg md:text-xl text-text-secondary mt-4 max-w-xl mx-auto lg:mx-0">
					Новые моторы прямо с завода для
					<strong class="text-text">Matiz, Nexia, Lanos, Solaris, Accent, Rio, Cerato, Sportage</strong>
					и других моделей. Гарантия 6 месяцев, новая комплектация, доставка по всей России.
				</p>

				<div class="flex flex-col sm:flex-row gap-3 mt-8 justify-center lg:justify-start">
					<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-7 py-3.5 rounded-xl hover:bg-primary-dark transition text-base shadow-lg shadow-primary/30">
						<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
						Заказать звонок
					</a>
					<a href="#products" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-7 py-3.5 rounded-xl hover:border-primary hover:text-primary transition text-base">
						<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
						Каталог двигателей
					</a>
				</div>

				<!-- Социальные доказательства -->
				<div class="flex flex-wrap gap-6 mt-6 justify-center lg:justify-start text-sm">
					<div class="flex items-center gap-2 text-text-secondary">
						<span class="text-primary font-extrabold text-lg">500+</span>
						<span>моторов отгружено</span>
					</div>
					<div class="flex items-center gap-2 text-text-secondary">
						<span class="text-primary font-extrabold text-lg">80+</span>
						<span>позиций на складе</span>
					</div>
					<div class="flex items-center gap-2 text-text-secondary">
						<span class="text-primary font-extrabold text-lg">100%</span>
						<span>довольных клиентов</span>
					</div>
				</div>

				<div class="mt-4 flex justify-center lg:justify-start">
					<div class="inline-flex items-center gap-2 bg-yellow-400 text-text font-extrabold px-3.5 py-2 rounded-lg text-sm shadow-md shadow-yellow-400/40 ring-1 ring-yellow-500/30">
						<span class="text-base animate-pulse">⚡</span>
						Отгружаем в день заказа при оформлении до 14:00
					</div>
				</div>

				<!-- Бейджи доверия — мобайл/планшет -->
				<div class="grid lg:hidden grid-cols-3 gap-4 mt-10 max-w-md mx-auto">
					<?php foreach ( $trust_badges as $b ) : ?>
						<div class="text-center">
							<div class="text-2xl mb-1"><?php echo esc_html( $b['icon'] ); ?></div>
							<div class="text-sm font-semibold text-text"><?php echo esc_html( $b['title'] ); ?></div>
							<div class="text-xs text-text-secondary"><?php echo esc_html( $b['sub'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Правая часть — иллюстрация -->
			<div class="flex-1 flex flex-col items-center w-full">
				<div class="image-decor w-full max-w-md aspect-[4/3] bg-gradient-to-br from-primary-dark via-primary to-primary-light flex items-center justify-center relative overflow-hidden">
					<div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 20%, white 0%, transparent 40%), radial-gradient(circle at 80% 70%, white 0%, transparent 40%);"></div>
					<svg class="w-2/3 h-2/3 text-white relative drop-shadow-lg" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<rect x="10" y="20" width="44" height="28" rx="3" />
						<rect x="14" y="14" width="8" height="6" rx="1" />
						<rect x="26" y="14" width="8" height="6" rx="1" />
						<rect x="38" y="14" width="8" height="6" rx="1" />
						<line x1="10" y1="30" x2="54" y2="30" />
						<line x1="10" y1="40" x2="54" y2="40" />
						<circle cx="20" cy="48" r="2" />
						<circle cx="44" cy="48" r="2" />
						<path d="M54 26 L60 26 L60 36 L54 36" />
						<path d="M10 32 L4 32" />
					</svg>
					<div class="absolute bottom-4 left-4 right-4 bg-white/15 backdrop-blur-sm rounded-lg px-3 py-2 text-white text-xs font-semibold flex items-center justify-between">
						<span>Daewoo · Hyundai · KIA</span>
						<span class="bg-accent text-white px-2 py-0.5 rounded text-[10px] font-bold">НОВЫЕ</span>
					</div>
				</div>

				<!-- Бейджи доверия — десктоп -->
				<div class="hidden lg:grid grid-cols-3 gap-4 mt-8 w-full max-w-md">
					<?php foreach ( $trust_badges as $b ) : ?>
						<div class="text-center">
							<div class="text-2xl mb-1"><?php echo esc_html( $b['icon'] ); ?></div>
							<div class="text-sm font-semibold text-text"><?php echo esc_html( $b['title'] ); ?></div>
							<div class="text-xs text-text-secondary"><?php echo esc_html( $b['sub'] ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
