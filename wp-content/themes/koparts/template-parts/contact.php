<?php
/**
 * Контакты (перенос Contact.tsx).
 */
?>
<section id="contact" class="bg-bg-light py-16 md:py-20">
	<div class="max-w-6xl mx-auto px-4">
		<div class="text-center mb-12">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Свяжитесь с нами</h2>
			<p class="text-text-secondary mt-3">Ответим на все вопросы по двигателям Daewoo, Hyundai и KIA</p>
		</div>

		<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-5xl mx-auto">
			<!-- Телефон -->
			<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="border border-border rounded-2xl p-6 text-center hover:shadow-md transition-shadow bg-white">
				<div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
					<?php echo koparts_icon_phone( 'w-6 h-6 text-primary' ); ?>
				</div>
				<h3 class="text-base font-bold text-text">Телефон</h3>
				<p class="text-primary font-bold text-lg mt-2"><?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?></p>
				<p class="text-xs text-text-secondary mt-1">Пн–Сб: 9:00–19:00</p>
			</a>

			<!-- MAX -->
			<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="border border-border rounded-2xl p-6 text-center hover:shadow-md transition-shadow bg-white">
				<div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden">
					<?php echo koparts_max_icon( 'w-12 h-12 rounded-xl' ); ?>
				</div>
				<h3 class="text-base font-bold text-text">MAX мессенджер</h3>
				<p class="text-primary font-bold text-lg mt-2">Написать</p>
				<p class="text-xs text-text-secondary mt-1">Ответим за 10 минут</p>
			</a>

			<!-- Telegram -->
			<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="border border-border rounded-2xl p-6 text-center hover:shadow-md transition-shadow bg-white">
				<div class="w-12 h-12 bg-[#0088cc]/10 rounded-full flex items-center justify-center mx-auto mb-4">
					<?php echo koparts_icon_telegram( 'w-7 h-7 text-[#0088cc]' ); ?>
				</div>
				<h3 class="text-base font-bold text-text">Telegram</h3>
				<p class="text-[#0088cc] font-bold text-lg mt-2">Написать</p>
				<p class="text-xs text-text-secondary mt-1">Ответим за 10 минут</p>
			</a>

			<!-- Адрес -->
			<div class="border border-border rounded-2xl p-6 text-center bg-white">
				<div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
					<svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
						<path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
					</svg>
				</div>
				<h3 class="text-base font-bold text-text">Склад / Самовывоз</h3>
				<p class="text-text font-semibold mt-2">г.Москва / Мытищи</p>
				<p class="text-xs text-text-secondary mt-1">Адрес уточняйте по телефону</p>
			</div>
		</div>

		<!-- Большой CTA -->
		<div class="mt-14 bg-primary rounded-2xl p-8 md:p-12 text-center text-white">
			<h3 class="text-xl md:text-2xl font-extrabold">Нужна консультация?</h3>
			<p class="text-white/80 mt-2 max-w-lg mx-auto text-sm md:text-base">
				Поможем подобрать двигатель Daewoo, Hyundai или KIA для вашего автомобиля. Звоните или пишите!
			</p>
			<div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
				<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center justify-center gap-2 bg-white text-primary font-bold px-8 py-3.5 rounded-xl hover:bg-gray-100 transition">
					<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
					<?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?>
				</a>
				<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white text-white font-bold px-8 py-3.5 rounded-xl hover:bg-white/10 transition">
					<?php echo koparts_max_icon( 'w-6 h-6 rounded' ); ?>
					MAX мессенджер
				</a>
				<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 border-2 border-white text-white font-bold px-8 py-3.5 rounded-xl hover:bg-white/10 transition">
					<?php echo koparts_icon_telegram( 'w-6 h-6' ); ?>
					Telegram
				</a>
			</div>
		</div>
	</div>
</section>
