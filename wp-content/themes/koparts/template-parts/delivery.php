<?php
/**
 * Доставка и оплата (перенос Delivery.tsx).
 */
$options = array(
	array(
		'icon'  => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>',
		'color' => 'bg-primary/10 text-primary',
		'title' => 'По Москве и МО до 30 км',
		'sub'   => 'Доставка в день заказа <span class="bg-green text-white font-extrabold px-1.5 py-0.5 rounded">бесплатно!</span>',
		'items' => array( 'Курьерская доставка до подъезда', 'Самовывоз со склада в Москве', 'Оплата при получении возможна' ),
	),
	array(
		'icon'  => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4M4 10v10a1 1 0 001 1h14a1 1 0 001-1V10M9 21V12h6v9" /></svg>',
		'color' => 'bg-accent/10 text-accent',
		'title' => 'Деловые Линии',
		'sub'   => '2–7 рабочих дней',
		'items' => array( 'Более 250 терминалов по РФ', 'Жёсткая упаковка двигателя', 'Страхование груза' ),
	),
	array(
		'icon'  => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>',
		'color' => 'bg-green/10 text-green',
		'title' => 'ПЭК',
		'sub'   => '2–8 рабочих дней',
		'items' => array( 'Более 200 филиалов по стране', 'Доставка до двери', 'Цена ниже, чем у Деловых Линий' ),
	),
	array(
		'icon'  => '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
		'color' => 'bg-primary/10 text-primary',
		'title' => 'Способы оплаты',
		'sub'   => 'Удобно для всех',
		'items' => array( 'Карта, СБП, перевод на счёт', 'Оплата при получении (по Москве)', 'Безналичный расчёт для юр. лиц' ),
	),
);
$steps = array(
	array( 'n' => 1, 'title' => 'Свяжитесь с нами', 'text' => 'Звоните, пишите в Telegram или MAX. Подскажем по двигателю и наличию.' ),
	array( 'n' => 2, 'title' => 'Уточним детали', 'text' => 'Менеджер пришлёт фото и видео мотора, согласует комплектацию.' ),
	array( 'n' => 3, 'title' => 'Оплата', 'text' => 'Карта, СБП, счёт для юр. лиц или наличные при самовывозе в Москве.' ),
	array( 'n' => 4, 'title' => 'Получение', 'text' => 'Самовывоз, курьер по Москве или ТК Деловые Линии / ПЭК / СДЭК.' ),
);
?>
<section id="delivery" class="bg-white py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Доставка и оплата</h2>
			<p class="text-text-secondary mt-3">Москва, регионы — отгружаем в день оплаты</p>
		</div>

		<!-- Карточки -->
		<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
			<?php foreach ( $options as $o ) : ?>
				<div class="border border-border rounded-2xl p-6 hover:shadow-md transition-shadow bg-white">
					<div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 <?php echo esc_attr( $o['color'] ); ?>">
						<?php echo $o['icon']; ?>
					</div>
					<h3 class="text-base font-extrabold text-text"><?php echo esc_html( $o['title'] ); ?></h3>
					<p class="text-xs text-text-secondary mt-1"><?php echo wp_kses_post( $o['sub'] ); ?></p>
					<ul class="mt-4 space-y-2 text-sm text-text-secondary">
						<?php foreach ( $o['items'] as $it ) : ?>
							<li class="flex items-start gap-2">
								<?php echo koparts_icon_check( 'w-4 h-4 text-green flex-shrink-0 mt-0.5' ); ?>
								<span><?php echo esc_html( $it ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- Как сделать заказ -->
		<div class="mt-14">
			<h3 class="text-xl md:text-2xl font-extrabold text-text text-center">Как сделать заказ</h3>
			<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
				<?php foreach ( $steps as $s ) : ?>
					<div class="bg-bg-light border border-border rounded-2xl p-6">
						<div class="w-10 h-10 rounded-full bg-primary text-white font-extrabold flex items-center justify-center"><?php echo esc_html( $s['n'] ); ?></div>
						<h4 class="text-base font-bold text-text mt-4"><?php echo esc_html( $s['title'] ); ?></h4>
						<p class="text-sm text-text-secondary mt-2"><?php echo esc_html( $s['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- CTA после шагов -->
			<div class="mt-10 bg-bg-light border border-border rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-center gap-5">
				<div class="flex-1 text-center md:text-left">
					<h4 class="text-lg md:text-xl font-extrabold text-text">Готовы заказать двигатель?</h4>
					<p class="text-sm text-text-secondary mt-1">Свяжитесь с менеджером — поможем подобрать и оформим заказ за 10 минут</p>
				</div>
				<div class="flex flex-wrap gap-2 justify-center">
					<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition text-sm">
						<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
						Заказать сейчас
					</a>
					<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-border text-text font-semibold px-5 py-2.5 rounded-lg hover:border-[#0088cc] hover:text-[#0088cc] transition text-sm bg-white">
						<?php echo koparts_icon_telegram( 'w-4 h-4 text-[#0088cc]' ); ?>
						Telegram
					</a>
					<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border border-border text-text font-semibold px-5 py-2.5 rounded-lg hover:border-primary hover:text-primary transition text-sm bg-white">
						<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
						MAX
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
