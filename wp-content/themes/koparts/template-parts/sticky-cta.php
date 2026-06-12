<?php
/**
 * Нижняя sticky-панель CTA (перенос StickyCTA.tsx) — появляется после прокрутки 400px.
 */
?>
<div id="kp-sticky-cta" class="fixed inset-x-0 bottom-0 z-40 bg-white border-t border-border shadow-[0_-4px_20px_rgba(0,0,0,0.08)] transition-transform duration-300 translate-y-full">
	<!-- Мобайл -->
	<div class="md:hidden grid grid-cols-3 gap-2 p-3">
		<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="flex flex-col items-center justify-center gap-0.5 bg-primary text-white text-xs font-bold py-2.5 rounded-lg hover:bg-primary-dark transition">
			<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
			Заказать
		</a>
		<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center justify-center gap-0.5 border border-border text-text text-xs font-bold py-2.5 rounded-lg hover:border-[#0088cc] hover:text-[#0088cc] transition">
			<?php echo koparts_icon_telegram( 'w-5 h-5 text-[#0088cc] animate-blink-pulse rounded-full' ); ?>
			Telegram
		</a>
		<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center justify-center gap-0.5 border border-border text-text text-xs font-bold py-2.5 rounded-lg hover:border-primary hover:text-primary transition">
			<?php echo koparts_max_icon( 'w-5 h-5 rounded animate-blink-pulse-max' ); ?>
			MAX
		</a>
	</div>

	<!-- Десктоп -->
	<div class="hidden md:flex max-w-6xl mx-auto px-4 py-3 items-center justify-between gap-4">
		<p class="text-sm font-bold text-text">Свяжитесь с нами — ответим на все вопросы по двигателям</p>
		<div class="flex items-center gap-3">
			<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center gap-2 bg-primary text-white font-bold px-5 py-2.5 rounded-lg hover:bg-primary-dark transition text-sm shadow-lg shadow-primary/20">
				<?php echo koparts_icon_phone( 'w-4 h-4' ); ?>
				<?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?>
			</a>
			<a href="<?php echo esc_url( KOPARTS_TELEGRAM_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 border border-border text-text font-bold px-5 py-2.5 rounded-lg hover:border-[#0088cc] hover:text-[#0088cc] transition text-sm">
				<?php echo koparts_icon_telegram( 'w-4 h-4 text-[#0088cc] animate-blink-pulse rounded-full' ); ?>
				Telegram
			</a>
			<a href="<?php echo esc_url( KOPARTS_MAX_URL ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 border border-border text-text font-bold px-5 py-2.5 rounded-lg hover:border-primary hover:text-primary transition text-sm">
				<?php echo koparts_max_icon( 'w-4 h-4 rounded animate-blink-pulse-max' ); ?>
				MAX
			</a>
		</div>
	</div>
</div>
