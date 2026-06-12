<?php
/**
 * Характеристики на главной (перенос Specs.tsx).
 */
$spec_rows = array(
	array( 'brand' => 'Daewoo', 'code' => 'F8CV', 'volume' => '0.8 л / 796 см³', 'power' => '51 л.с.', 'type' => 'Бензин, SOHC', 'fits' => 'Matiz, Spark' ),
	array( 'brand' => 'Daewoo', 'code' => 'A15SMS', 'volume' => '1.5 л', 'power' => '80 л.с.', 'type' => 'Бензин, SOHC', 'fits' => 'Nexia, Lanos' ),
	array( 'brand' => 'Hyundai', 'code' => 'G4EE', 'volume' => '1.4 л', 'power' => '97 л.с.', 'type' => 'Бензин, DOHC 16V', 'fits' => 'Getz, Accent' ),
	array( 'brand' => 'Hyundai', 'code' => 'G4FA', 'volume' => '1.4 л', 'power' => '107 л.с.', 'type' => 'Бензин, DOHC 16V', 'fits' => 'Solaris, Accent' ),
	array( 'brand' => 'Hyundai', 'code' => 'G4FC', 'volume' => '1.6 л', 'power' => '123 л.с.', 'type' => 'Бензин, DOHC 16V', 'fits' => 'Solaris, i30' ),
	array( 'brand' => 'Hyundai', 'code' => 'D4EA', 'volume' => '2.0 л', 'power' => '112 л.с.', 'type' => 'Дизель, CRDi', 'fits' => 'Tucson, Sportage' ),
	array( 'brand' => 'KIA', 'code' => 'G4FG', 'volume' => '1.6 л', 'power' => '123 л.с.', 'type' => 'Бензин, DOHC 16V', 'fits' => 'Rio, Cerato' ),
	array( 'brand' => 'KIA', 'code' => 'G4KD', 'volume' => '2.0 л', 'power' => '150 л.с.', 'type' => 'Бензин, DOHC 16V', 'fits' => 'Sportage, Optima' ),
	array( 'brand' => 'KIA', 'code' => 'D4HB', 'volume' => '2.2 л', 'power' => '197 л.с.', 'type' => 'Дизель, CRDi', 'fits' => 'Sorento, Santa Fe' ),
);
$features = array(
	array( 'title' => 'Только новые моторы', 'text' => 'Новые двигатели прямо с заводов Hyundai-Kia и GM Korea. Заводская упаковка и консервация.' ),
	array( 'title' => 'Проверка перед отправкой', 'text' => 'Контроль комплектации и упаковки, фото и видео по запросу перед отгрузкой.' ),
	array( 'title' => 'Гарантия 12 месяцев', 'text' => 'Заводская гарантия производителя. Заменим или вернём деньги при заводском дефекте.' ),
	array( 'title' => 'Доставка по всей РФ', 'text' => 'Деловые Линии, ПЭК, СДЭК. Москва — курьером за 1–2 дня. Регионы — 2–8 дней.' ),
);
$row_count = count( $spec_rows );
?>
<section id="specs" class="bg-bg-light py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-10">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Характеристики двигателей</h2>
			<p class="text-text-secondary mt-3">Краткая сводка по самым востребованным моторам Daewoo, Hyundai и KIA</p>
		</div>

		<div class="max-w-5xl mx-auto bg-white rounded-2xl border border-border overflow-hidden">
			<!-- Шапка таблицы -->
			<div class="hidden md:grid grid-cols-[110px_110px_1.2fr_1fr_1.4fr_1.4fr] gap-4 px-6 py-3.5 bg-bg-light border-b border-border text-xs font-bold text-text-secondary uppercase tracking-wider">
				<span>Бренд</span>
				<span>Код</span>
				<span>Объём</span>
				<span>Мощность</span>
				<span>Тип</span>
				<span>Применяется на</span>
			</div>

			<?php foreach ( $spec_rows as $i => $e ) : ?>
				<div class="grid md:grid-cols-[110px_110px_1.2fr_1fr_1.4fr_1.4fr] gap-2 md:gap-4 px-5 md:px-6 py-4 text-sm <?php echo 0 === $i % 2 ? 'bg-white' : 'bg-bg-light'; ?><?php echo $i < $row_count - 1 ? ' border-b border-border' : ''; ?>">
					<span class="font-bold text-primary"><?php echo esc_html( $e['brand'] ); ?></span>
					<span class="font-mono font-semibold text-text"><?php echo esc_html( $e['code'] ); ?></span>
					<span class="text-text"><span class="md:hidden text-text-secondary text-xs">Объём: </span><?php echo esc_html( $e['volume'] ); ?></span>
					<span class="text-text font-semibold"><span class="md:hidden text-text-secondary text-xs font-normal">Мощность: </span><?php echo esc_html( $e['power'] ); ?></span>
					<span class="text-text-secondary"><span class="md:hidden text-text-secondary text-xs">Тип: </span><?php echo esc_html( $e['type'] ); ?></span>
					<span class="text-text-secondary"><span class="md:hidden text-text-secondary text-xs">Авто: </span><?php echo esc_html( $e['fits'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- Почему мы -->
		<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-12">
			<?php foreach ( $features as $f ) : ?>
				<div class="bg-white border border-border rounded-2xl p-6 hover:shadow-md transition-shadow">
					<div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center mb-4">
						<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
					</div>
					<h3 class="text-base font-bold text-text"><?php echo esc_html( $f['title'] ); ?></h3>
					<p class="text-sm text-text-secondary mt-2"><?php echo esc_html( $f['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- CTA-блок -->
		<div class="mt-12 max-w-4xl mx-auto bg-gradient-to-br from-primary to-primary-dark rounded-2xl p-8 md:p-10 text-center text-white shadow-xl shadow-primary/20">
			<div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full mb-4">
				<span class="w-2 h-2 bg-green rounded-full animate-pulse"></span>
				Отгружаем в день заказа
			</div>
			<h3 class="text-2xl md:text-3xl font-extrabold">Получите расчёт стоимости с доставкой</h3>
			<p class="text-white/85 mt-3 text-sm md:text-base max-w-2xl mx-auto">
				Назовите код двигателя или VIN автомобиля — менеджер пришлёт цену, фото мотора со склада и сроки доставки в ваш город
			</p>
			<div class="flex flex-col sm:flex-row gap-3 justify-center mt-7">
				<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 bg-white text-primary font-bold px-7 py-3.5 rounded-xl hover:bg-bg-light transition">
					<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
					Заказать звонок
				</a>
				<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-bold px-7 py-3.5 rounded-xl hover:bg-white/10 transition">
					<?php echo koparts_icon_telegram( 'w-5 h-5' ); ?>
					Написать в Telegram
				</a>
				<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-bold px-7 py-3.5 rounded-xl hover:bg-white/10 transition">
					<?php echo koparts_max_icon( 'w-5 h-5 rounded' ); ?>
					Написать в MAX
				</a>
			</div>
		</div>
	</div>
</section>
