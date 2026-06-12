<?php
/**
 * Форма «Оставить заявку» (перенос RequestForm.tsx). Отправка через admin-ajax (JS).
 */
?>
<section class="bg-bg-light py-16 md:py-20" id="kp-request-section">
	<div class="max-w-xl mx-auto px-4" id="kp-request-wrap">
		<div class="text-center mb-8">
			<h2 class="text-2xl md:text-3xl font-extrabold text-text">Оставить заявку</h2>
			<p class="text-text-secondary mt-3 text-sm md:text-base">Перезвоним в течение 15 минут в рабочее время</p>
		</div>

		<form id="kp-request-form" class="bg-white border border-border rounded-2xl p-6 md:p-8 space-y-5">
			<div>
				<label for="req-name" class="block text-sm font-semibold text-text mb-1.5">Имя</label>
				<input id="req-name" type="text" placeholder="Ваше имя" class="w-full px-4 py-3 border border-border rounded-xl bg-bg-light text-text placeholder:text-text-secondary text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition" />
			</div>

			<div>
				<label for="req-phone" class="block text-sm font-semibold text-text mb-1.5">Телефон <span class="text-accent">*</span></label>
				<input id="req-phone" type="tel" required placeholder="+7 (___) ___-__-__" class="w-full px-4 py-3 border border-border rounded-xl bg-bg-light text-text placeholder:text-text-secondary text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition" />
			</div>

			<div>
				<label for="req-comment" class="block text-sm font-semibold text-text mb-1.5">Комментарий</label>
				<textarea id="req-comment" rows="3" placeholder="Укажите модель авто, VIN или код двигателя" class="w-full px-4 py-3 border border-border rounded-xl bg-bg-light text-text placeholder:text-text-secondary text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition resize-none"></textarea>
			</div>

			<div class="flex items-start gap-2">
				<input id="req-agree" type="checkbox" class="mt-0.5 w-4 h-4 rounded border-border text-primary focus:ring-primary/30 flex-shrink-0" />
				<label for="req-agree" class="text-xs text-text-secondary leading-relaxed">
					Я даю согласие на обработку моих персональных данных в соответствии с
					<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" target="_blank" class="text-primary underline hover:text-primary-dark transition">Политикой конфиденциальности</a>
				</label>
			</div>

			<div id="kp-request-error" class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 hidden"></div>

			<button type="submit" id="kp-request-submit" disabled class="w-full bg-primary text-white font-bold px-6 py-3.5 rounded-xl hover:bg-primary-dark transition text-base shadow-lg shadow-primary/20 disabled:opacity-50 disabled:cursor-not-allowed">
				Отправить заявку
			</button>
		</form>
	</div>

	<!-- Сообщение об успехе (показывает JS) -->
	<div class="max-w-2xl mx-auto px-4 text-center hidden" id="kp-request-success">
		<div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green/15 mb-6">
			<?php echo koparts_icon_check( 'w-8 h-8 text-green' ); ?>
		</div>
		<h2 class="text-2xl md:text-3xl font-extrabold text-text">Заявка отправлена!</h2>
		<p class="text-text-secondary mt-3 text-base">Менеджер перезвонит вам в течение 15 минут в рабочее время.</p>
		<a href="<?php echo esc_attr( koparts_tel_href() ); ?>" class="inline-flex items-center gap-2 mt-6 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-dark transition">
			<?php echo koparts_icon_phone( 'w-5 h-5' ); ?>
			<?php echo esc_html( KOPARTS_PHONE_DISPLAY ); ?>
		</a>
	</div>
</section>
