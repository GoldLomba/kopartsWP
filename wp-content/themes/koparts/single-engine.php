<?php
/**
 * Страница двигателя (перенос EnginePage.tsx).
 */
get_header();

$engine = koparts_get_engine( get_the_ID() );
if ( ! $engine ) {
	wp_safe_redirect( home_url( '/' ) );
	exit;
}

$tel          = koparts_tel_href();
$engine_img   = koparts_engine_image( $engine['code'] );
$trust_badges = array(
	array( 'icon' => '🛡️', 'title' => 'Гарантия', 'sub' => '6 месяцев' ),
	array( 'icon' => '📋', 'title' => 'Декларация', 'sub' => 'для ГИБДД' ),
	array( 'icon' => '🚚', 'title' => 'Доставка', 'sub' => 'По всей РФ' ),
);
$has_variants = ! empty( $engine['variants'] );
?>

<!-- Hero -->
<section class="bg-white py-12 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
			<div class="flex-1 text-center lg:text-left">
				<div class="inline-flex items-center gap-2 bg-green text-white text-sm font-extrabold px-3.5 py-2 rounded-full mb-5 shadow-md shadow-green/30">
					<span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
					В наличии на складе в Москве · Доставка по всей РФ
				</div>

				<div class="inline-block text-xs font-extrabold tracking-wider px-2.5 py-1 rounded-md mb-3" style="background-color: <?php echo esc_attr( $engine['brandColor'] ); ?>15; color: <?php echo esc_attr( $engine['brandColor'] ); ?>;">
					<?php echo esc_html( $engine['brand'] ); ?>
				</div>

				<h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-text leading-tight">
					Двигатель <span class="text-primary"><?php echo esc_html( $engine['code'] ); ?></span>
					<?php if ( $engine['volumeLabel'] ) : ?>
						<span class="text-text-secondary font-bold"> <?php echo esc_html( $engine['volumeLabel'] ); ?></span>
					<?php endif; ?>
				</h1>

				<p class="text-lg md:text-xl text-text-secondary mt-4 max-w-xl mx-auto lg:mx-0">
					<?php echo esc_html( $engine['description'] ); ?>
				</p>

				<div class="mt-6 flex items-baseline gap-3 justify-center lg:justify-start">
					<p class="text-3xl font-extrabold text-primary"><?php echo esc_html( $engine['price'] ); ?></p>
					<span class="text-sm font-extrabold text-green bg-green/10 px-2.5 py-1 rounded-lg">🚚 ДОСТАВКА БЕСПЛАТНО</span>
				</div>
				<p class="mt-2 text-sm text-accent font-semibold flex items-center gap-1.5 justify-center lg:justify-start">
					<span class="w-1.5 h-1.5 bg-accent rounded-full animate-pulse"></span>
					Сейчас в наличии — успейте заказать
				</p>
				<?php if ( $engine['stockCount'] ) : ?>
					<div class="mt-3 inline-flex items-center gap-2 bg-accent/10 border border-accent/20 text-accent text-sm font-semibold px-3 py-1.5 rounded-lg">
						<svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
						Осталось <?php echo esc_html( $engine['stockCount'] ); ?> шт. — торопитесь
					</div>
				<?php endif; ?>
				<div class="mt-3 inline-flex items-center gap-2 bg-yellow-400 text-text font-extrabold px-3.5 py-2 rounded-lg text-sm shadow-md shadow-yellow-400/40 ring-1 ring-yellow-500/30">
					<span class="text-base animate-pulse">⚡</span>
					Отгружаем в день заказа при оформлении до 14:00
				</div>

				<!-- Социальные доказательства (заполняет JS) -->
				<div class="mt-4 flex flex-col gap-2 items-center lg:items-start">
					<div class="inline-flex items-center gap-2 bg-primary/8 border border-primary/20 rounded-lg px-3.5 py-2 text-sm">
						<svg class="w-4 h-4 text-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
						<span class="text-text-secondary">Продано в этом месяце:</span>
						<span class="font-extrabold text-primary" id="kp-sold-count"></span>
						<span class="text-text-secondary text-xs" id="kp-sold-date"></span>
					</div>
					<div class="flex items-center gap-2 bg-bg-light border border-border rounded-lg px-3.5 py-2 text-sm w-72">
						<span class="w-2 h-2 bg-green rounded-full flex-shrink-0 animate-pulse"></span>
						<span class="text-text font-medium overflow-hidden whitespace-nowrap transition-opacity duration-300 opacity-100" id="kp-recent-order"></span>
					</div>
				</div>

				<div class="flex flex-col sm:flex-row gap-3 mt-6 justify-center lg:justify-start">
					<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-7 py-3.5 rounded-xl hover:bg-primary-dark transition text-base shadow-lg shadow-primary/30">
						<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
						Купить сейчас
					</a>
					<button
						type="button"
						id="kp-cart-toggle"
						data-slug="<?php echo esc_attr( $engine['slug'] ); ?>"
						data-code="<?php echo esc_attr( $engine['code'] ); ?>"
						data-title="<?php echo esc_attr( trim( 'Двигатель ' . $engine['code'] . ( $engine['volumeLabel'] ? ' ' . $engine['volumeLabel'] : '' ) ) ); ?>"
						data-brand="<?php echo esc_attr( $engine['brand'] ); ?>"
						data-price="<?php echo esc_attr( $engine['price'] ); ?>"
						class="inline-flex items-center justify-center gap-2 font-semibold px-7 py-3.5 rounded-xl transition text-base shadow-lg bg-green text-white hover:bg-green-light shadow-green/30"
					>
						<span id="kp-cart-toggle-icon"><?php echo koparts_icon_cart( 'w-5 h-5', '2' ); ?></span>
						<span id="kp-cart-toggle-label">В корзину</span>
					</button>
					<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-7 py-3.5 rounded-xl hover:border-primary hover:text-primary transition text-base">
						<?php echo koparts_icon_telegram( 'w-5 h-5 text-[#0088cc]' ); ?>
						Telegram
					</a>
					<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-7 py-3.5 rounded-xl hover:border-primary hover:text-primary transition text-base">
						<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
						MAX
					</a>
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

			<div class="flex-1 flex flex-col items-center w-full">
				<div class="relative flex items-center justify-center bg-bg-light rounded-2xl border border-border overflow-hidden cursor-zoom-in w-full max-w-xl aspect-[4/3]" data-lightbox-src="<?php echo esc_url( $engine_img ); ?>" data-lightbox-alt="Двигатель <?php echo esc_attr( $engine['code'] ); ?>">
					<img src="<?php echo esc_url( $engine_img ); ?>" alt="Двигатель <?php echo esc_attr( $engine['code'] ); ?>" loading="lazy" class="w-full h-full object-cover" />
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

<?php if ( $has_variants ) : ?>
<!-- Варианты исполнения -->
<section id="variants" class="bg-bg-light py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">
				<?php echo 2 === count( $engine['variants'] ) ? 'Два варианта исполнения' : 'Варианты исполнения'; ?>
			</h2>
			<p class="text-text-secondary mt-3 max-w-2xl mx-auto">Выберите модификацию под систему вашего автомобиля.</p>
		</div>

		<div class="grid md:grid-cols-2 gap-6">
			<?php foreach ( $engine['variants'] as $v ) : ?>
				<article class="bg-white border border-border rounded-2xl overflow-hidden hover:shadow-lg transition-shadow flex flex-col">
					<div class="relative h-56 bg-bg-light flex items-center justify-center">
						<?php $v_img = ! empty( $v['image'] ) ? koparts_asset( 'img/' . $v['image'] ) : $engine_img; ?>
						<img src="<?php echo esc_url( $v_img ); ?>" alt="<?php echo esc_attr( $v['title'] ); ?>" loading="lazy" class="w-full h-full max-h-52 object-contain px-4 py-3" />
						<span class="absolute top-3 left-3 <?php echo esc_attr( $v['badgeBg'] ); ?> text-white text-xs font-bold px-2.5 py-1 rounded-md"><?php echo esc_html( $v['badge'] ); ?></span>
						<span class="absolute top-3 right-3 bg-accent text-white text-xs font-bold px-2.5 py-1 rounded-md">Новый</span>
					</div>

					<div class="p-6 flex flex-col flex-1">
						<h3 class="text-lg font-extrabold text-text"><?php echo esc_html( $v['title'] ); ?></h3>
						<p class="text-sm text-text-secondary mt-1"><?php echo esc_html( $v['subtitle'] ); ?></p>

						<p class="text-2xl font-extrabold text-primary mt-4"><?php echo esc_html( $v['price'] ); ?></p>

						<ul class="mt-4 space-y-2 text-sm text-text-secondary flex-1">
							<?php foreach ( $v['features'] as $f ) : ?>
								<li class="flex items-start gap-2">
									<?php echo koparts_icon_check( 'w-4 h-4 text-green flex-shrink-0 mt-0.5' ); ?>
									<span><?php echo esc_html( $f ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="mt-5">
							<p class="text-xs text-text-secondary uppercase tracking-wide font-semibold mb-2">Подходит на</p>
							<div class="flex flex-wrap gap-1.5">
								<?php foreach ( $v['fits'] as $f ) : ?>
									<span class="bg-yellow-50 text-yellow-800 border border-yellow-200 text-xs font-medium px-2.5 py-1 rounded-md"><?php echo esc_html( $f ); ?></span>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="mt-6 flex gap-2">
							<a href="<?php echo esc_attr( $tel ); ?>" class="flex-1 inline-flex items-center justify-center gap-1.5 bg-primary text-white text-sm font-semibold px-3 py-2.5 rounded-lg hover:bg-primary-dark transition">Купить сейчас</a>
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
	</div>
</section>
<?php else : ?>
<!-- Описание и комплектация -->
<section class="bg-bg-light py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Описание и комплектация</h2>
			<p class="text-text-secondary mt-3 max-w-2xl mx-auto">Только новые двигатели в заводской упаковке. Полный комплект навесного — по запросу.</p>
		</div>

		<div class="grid md:grid-cols-5 gap-6">
			<div class="md:col-span-3 bg-white border border-border rounded-2xl p-6 md:p-8">
				<h3 class="text-lg font-extrabold text-text">Особенности</h3>
				<ul class="mt-4 space-y-3 text-sm text-text-secondary">
					<?php foreach ( $engine['features'] as $f ) : ?>
						<li class="flex items-start gap-2">
							<?php echo koparts_icon_check( 'w-5 h-5 text-green flex-shrink-0 mt-0.5' ); ?>
							<span><?php echo esc_html( $f ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="mt-6 flex gap-2">
					<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition text-sm">Купить сейчас</a>
					<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 border-2 border-border text-text font-semibold px-5 py-2.5 rounded-lg hover:border-primary hover:text-primary transition text-sm">
					<?php echo koparts_icon_telegram( 'w-5 h-5 text-[#0088cc]' ); ?>
					Telegram
					</a>
					<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 border-2 border-border text-text font-semibold px-5 py-2.5 rounded-lg hover:border-primary hover:text-primary transition text-sm">
						<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
						MAX
					</a>
				</div>
			</div>

			<div class="md:col-span-2 bg-white border border-border rounded-2xl p-6 md:p-8">
				<h3 class="text-lg font-extrabold text-text">Применяется на</h3>
				<ul class="mt-4 divide-y divide-border">
					<?php foreach ( $engine['applications'] as $a ) : ?>
						<li class="py-2.5 flex items-center justify-between text-sm">
							<span class="text-text font-semibold"><?php echo esc_html( $a['model'] ); ?></span>
							<span class="text-text-secondary text-xs"><?php echo esc_html( $a['years'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- Зачем ремонтировать -->
<section class="bg-text py-14 md:py-18">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-10">
			<h2 class="text-2xl md:text-3xl font-extrabold text-white leading-snug">
				Зачем ремонтировать,<br class="hidden sm:block" /> если можно поставить новый?
			</h2>
		</div>
		<div class="grid md:grid-cols-3 gap-5">
			<div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col gap-4">
				<div class="text-4xl">💸</div>
				<p class="text-white/90 text-base leading-relaxed font-medium">
					Не трать деньги на ремонт старого ржавого двигателя — поставь <span class="text-accent font-extrabold">НОВЫЙ двигатель</span> и забудь о проблемах.
				</p>
			</div>
			<div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col gap-4">
				<div class="text-4xl">🔧</div>
				<p class="text-white/90 text-base leading-relaxed font-medium">
					Ремонт сегодня — поломка завтра. <span class="text-accent font-extrabold">НОВЫЙ двигатель</span> — решение на годы.
				</p>
			</div>
			<div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col gap-4">
				<div class="text-4xl">🛡️</div>
				<p class="text-white/90 text-base leading-relaxed font-medium">
					Купи новый двигатель с гарантией 6 месяцев и <span class="text-accent font-extrabold">забудь о ремонтах.</span>
				</p>
			</div>
		</div>
	</div>
</section>

<!-- Видеообзор -->
<section class="bg-white py-14 md:py-18 border-y border-border">
	<div class="max-w-5xl mx-auto px-4">
		<div class="bg-gradient-to-br from-primary-dark via-primary to-primary-light rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center gap-8 relative overflow-hidden shadow-xl shadow-primary/20">
			<div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 10% 30%, white 0%, transparent 50%), radial-gradient(circle at 90% 70%, white 0%, transparent 50%);"></div>

			<div class="relative flex-shrink-0 w-24 h-24 md:w-28 md:h-28 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center ring-2 ring-white/30">
				<svg class="w-12 h-12 md:w-14 md:h-14 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
					<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
				</svg>
			</div>

			<div class="relative flex-1 text-center md:text-left">
				<div class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-bold px-3 py-1.5 rounded-full mb-3 uppercase tracking-wide">
					<span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
					Бесплатно
				</div>
				<h2 class="text-2xl md:text-3xl font-extrabold text-white leading-tight">Заказать видеообзор двигателя онлайн</h2>
				<p class="text-white/85 mt-2 text-base md:text-lg font-medium">В живую покажем ваш двигатель — состояние, маркировку и комплектацию</p>

				<div class="flex flex-col sm:flex-row gap-3 mt-6 justify-center md:justify-start">
					<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-white text-primary font-bold px-6 py-3 rounded-xl hover:bg-bg-light transition text-sm shadow-lg shadow-black/15">
						<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
						Позвонить
					</a>
					<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/15 transition text-sm">
						<?php echo koparts_icon_telegram( 'w-4 h-4' ); ?>
						Telegram
					</a>
					<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/15 transition text-sm">
						<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
						MAX
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Технические характеристики -->
<section id="specs" class="bg-white py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-10">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Технические характеристики</h2>
			<p class="text-text-secondary mt-3"><?php echo esc_html( $engine['title'] ); ?></p>
		</div>

		<div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
			<div class="bg-white rounded-2xl border border-border overflow-hidden">
				<?php $spec_count = count( $engine['specs'] ); ?>
				<?php foreach ( $engine['specs'] as $i => $s ) : ?>
					<div class="flex items-center justify-between px-5 md:px-6 py-3.5 text-sm <?php echo 0 === $i % 2 ? 'bg-white' : 'bg-bg-light'; ?><?php echo $i < $spec_count - 1 ? ' border-b border-border' : ''; ?>">
						<span class="text-text-secondary font-medium"><?php echo esc_html( $s['label'] ); ?></span>
						<span class="text-text font-semibold text-right"><?php echo esc_html( $s['value'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $has_variants ) : ?>
				<div class="bg-bg-light rounded-2xl border border-border p-6 md:p-8">
					<h3 class="text-lg font-extrabold text-text">Применяется на</h3>
					<ul class="mt-4 divide-y divide-border">
						<?php foreach ( $engine['applications'] as $a ) : ?>
							<li class="py-3 flex items-center justify-between text-sm">
								<span class="text-text font-semibold"><?php echo esc_html( $a['model'] ); ?></span>
								<span class="text-text-secondary text-xs"><?php echo esc_html( $a['years'] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php else : ?>
				<div class="bg-bg-light rounded-2xl border border-border p-6 md:p-8 flex flex-col">
					<h3 class="text-lg font-extrabold text-text">Нужна консультация?</h3>
					<p class="text-sm text-text-secondary mt-3">
						Поможем определить нужную модификацию двигателя <?php echo esc_html( $engine['code'] ); ?> под ваш автомобиль —
						пришлите VIN или фото шильдика мотора.
					</p>
					<div class="mt-auto pt-6 flex flex-col gap-2">
						<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-5 py-3 rounded-lg hover:bg-primary-dark transition text-sm"><?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?></a>
						<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-5 py-3 rounded-lg hover:border-primary hover:text-primary transition text-sm">
							<?php echo koparts_icon_telegram( 'w-5 h-5 text-[#0088cc]' ); ?>
							Написать в Telegram
						</a>
						<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-border text-text font-semibold px-5 py-3 rounded-lg hover:border-primary hover:text-primary transition text-sm">
							<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
							Написать в MAX
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- CTA в середине страницы -->
<section class="bg-gradient-to-r from-primary-dark to-primary py-10">
	<div class="max-w-6xl mx-auto px-4">
		<div class="flex flex-col md:flex-row items-center gap-6">
			<div class="flex-1 text-center md:text-left">
				<p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">Не откладывайте</p>
				<h3 class="text-xl md:text-2xl font-extrabold text-white">Двигатель <?php echo esc_html( $engine['code'] ); ?> — <?php echo esc_html( $engine['price'] ); ?></h3>
				<p class="text-white/80 text-sm mt-1.5">Отгружаем в день заказа · Гарантия 6 мес. · Документы для ГИБДД</p>
				<?php if ( $engine['stockCount'] ) : ?>
					<p class="text-sm font-bold text-yellow-300 mt-2 flex items-center gap-1.5 justify-center md:justify-start">
						<span>⚠</span> Осталось <?php echo esc_html( $engine['stockCount'] ); ?> шт. на складе
					</p>
				<?php endif; ?>
			</div>
			<div class="flex flex-wrap gap-2 justify-center">
				<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-white text-primary font-bold px-6 py-3 rounded-xl hover:bg-bg-light transition text-sm">
					<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
					Купить сейчас
				</a>
				<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10 transition text-sm">
					<?php echo koparts_icon_telegram( 'w-4 h-4' ); ?>
					Telegram
				</a>
				<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10 transition text-sm">
					<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
					MAX
				</a>
			</div>
		</div>
	</div>
</section>

<?php if ( ! empty( $engine['reviews'] ) ) : ?>
<!-- Отзывы -->
<?php
$reviews_count = count( $engine['reviews'] );
$avg_rating    = array_sum( array_column( $engine['reviews'], 'rating' ) ) / $reviews_count;
if ( 1 === $reviews_count ) {
	$reviews_word = 'отзыв';
} elseif ( $reviews_count < 5 ) {
	$reviews_word = 'отзыва';
} else {
	$reviews_word = 'отзывов';
}
?>
<section class="bg-white py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-10">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Отзывы покупателей</h2>
			<div class="mt-3 inline-flex items-center gap-2">
				<?php echo koparts_stars( (int) round( $avg_rating ) ); ?>
				<span class="text-sm font-semibold text-text">
					<?php echo esc_html( number_format( $avg_rating, 1 ) . ' / 5 · ' . $reviews_count . ' ' . $reviews_word ); ?>
				</span>
			</div>
		</div>

		<div class="grid sm:grid-cols-2 gap-6">
			<?php foreach ( $engine['reviews'] as $r ) : ?>
				<article class="border border-border rounded-2xl overflow-hidden bg-white hover:shadow-md transition-shadow flex flex-col">
					<?php if ( ! empty( $r['src'] ) ) : ?>
						<img src="<?php echo esc_url( koparts_asset( 'img/' . $r['src'] ) ); ?>" alt="Отзыв <?php echo esc_attr( $r['author'] ); ?>" loading="lazy" class="w-full aspect-[4/3] object-cover bg-bg-light" />
					<?php endif; ?>
					<div class="p-5 md:p-6 flex flex-col flex-1">
						<div class="flex items-start gap-3">
							<div class="w-10 h-10 rounded-full bg-primary text-white font-extrabold flex items-center justify-center flex-shrink-0">
								<?php echo esc_html( mb_substr( $r['author'], 0, 1 ) ); ?>
							</div>
							<div class="flex-1 min-w-0">
								<div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
									<span class="font-extrabold text-text"><?php echo esc_html( $r['author'] ); ?></span>
									<?php if ( ! empty( $r['location'] ) ) : ?>
										<span class="text-xs text-text-secondary"><?php echo esc_html( $r['location'] ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $r['date'] ) ) : ?>
										<span class="text-xs text-text-secondary">· <?php echo esc_html( $r['date'] ); ?></span>
									<?php endif; ?>
								</div>
								<div class="mt-1">
									<?php echo koparts_stars( (int) $r['rating'] ); ?>
								</div>
							</div>
						</div>
						<p class="mt-4 text-text-secondary text-sm leading-relaxed"><?php echo esc_html( $r['text'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( ! empty( $engine['faq'] ) ) : ?>
<!-- FAQ -->
<section class="bg-bg-light py-16 md:py-20">
	<div class="max-w-3xl mx-auto px-4">
		<h2 class="text-2xl md:text-3xl font-extrabold text-text text-center mb-10">Часто задаваемые вопросы</h2>
		<div class="space-y-3">
			<?php foreach ( $engine['faq'] as $item ) : ?>
				<div class="bg-white border border-border rounded-2xl overflow-hidden kp-faq-item">
					<button type="button" class="w-full flex items-center justify-between gap-4 px-6 py-4 text-left hover:bg-bg-light transition-colors kp-faq-toggle">
						<span class="font-semibold text-text text-sm md:text-base"><?php echo esc_html( $item['q'] ); ?></span>
						<svg class="w-5 h-5 text-text-secondary flex-shrink-0 transition-transform duration-200 kp-faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
					</button>
					<div class="px-6 pb-5 text-text-secondary text-sm leading-relaxed border-t border-border pt-4 hidden kp-faq-answer">
						<?php echo esc_html( $item['a'] ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/delivery' ); ?>

<!-- Скидка 5% -->
<section class="bg-gradient-to-br from-yellow-300 via-yellow-400 to-amber-500 py-16 md:py-20 relative overflow-hidden">
	<div class="absolute inset-0 opacity-25 pointer-events-none" style="background-image: radial-gradient(circle at 20% 20%, white 0%, transparent 40%), radial-gradient(circle at 80% 70%, white 0%, transparent 45%);"></div>
	<div class="max-w-4xl mx-auto px-4 text-center relative">
		<div class="inline-flex items-center gap-2 bg-text/15 text-text text-xs font-extrabold px-3 py-1.5 rounded-full mb-5 uppercase tracking-wide">
			<span>🎁</span> Специальное предложение
		</div>
		<h2 class="text-3xl md:text-5xl font-extrabold text-text leading-tight">
			Узнайте, как получить <span class="text-primary whitespace-nowrap">скидку 5%</span>
		</h2>
		<p class="text-text mt-5 text-base md:text-lg max-w-2xl mx-auto font-medium">
			Позвоните или напишите нам <span class="inline-block bg-text text-yellow-300 font-extrabold px-2.5 py-0.5 rounded-md">«Хочу скидку 5%»</span>
		</p>

		<div class="flex flex-col sm:flex-row gap-3 justify-center mt-8">
			<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-text text-white font-bold px-7 py-3.5 rounded-xl hover:bg-primary transition text-base shadow-lg shadow-black/20">
				<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
				Позвонить
			</a>
			<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-white text-text font-bold px-7 py-3.5 rounded-xl hover:bg-bg-light transition text-base border-2 border-text/10">
				<?php echo koparts_icon_telegram( 'w-5 h-5 text-[#0088cc]' ); ?>
				Telegram
			</a>
			<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 bg-white text-text font-bold px-7 py-3.5 rounded-xl hover:bg-bg-light transition text-base border-2 border-text/10">
				<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
				MAX
			</a>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/contact' ); ?>

<!-- Десктопная sticky-панель двигателя -->
<div id="kp-engine-sticky" class="hidden md:flex fixed inset-x-0 bottom-0 z-40 bg-white border-t border-border shadow-[0_-4px_20px_rgba(0,0,0,0.08)] transition-transform duration-300 translate-y-full">
	<div class="max-w-6xl mx-auto px-4 py-3 w-full flex items-center justify-between gap-4">
		<div>
			<p class="text-base font-extrabold text-text">Двигатель <?php echo esc_html( $engine['code'] ); ?> — <?php echo esc_html( $engine['price'] ); ?></p>
			<p class="text-xs text-text-secondary">Новый · Гарантия 6 мес. · Отгрузка в день оплаты</p>
		</div>
		<div class="flex items-center gap-2 flex-shrink-0">
			<?php if ( $engine['stockCount'] ) : ?>
				<span class="hidden lg:inline-flex items-center gap-1.5 text-xs font-semibold text-accent bg-accent/10 border border-accent/20 px-3 py-1.5 rounded-full">
					⚠ Осталось <?php echo esc_html( $engine['stockCount'] ); ?> шт.
				</span>
			<?php endif; ?>
			<a href="<?php echo esc_attr( $tel ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-bold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition text-sm shadow-lg shadow-primary/20">
				<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
				Купить сейчас
			</a>
			<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-border text-text font-semibold px-4 py-2.5 rounded-lg hover:border-[#0088cc] hover:text-[#0088cc] transition text-sm">
				<?php echo koparts_icon_telegram( 'w-4 h-4 text-[#0088cc]' ); ?>
				Telegram
			</a>
			<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-border text-text font-semibold px-4 py-2.5 rounded-lg hover:border-primary hover:text-primary transition text-sm">
				<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
				MAX
			</a>
		</div>
	</div>
</div>

<?php get_footer(); ?>
